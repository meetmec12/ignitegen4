<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * ControllerGenerator
 *
 * Generates a controller covering List, Add, Edit, View and Delete for a
 * given database table, with custom code hooks in every method.
 *
 * When the per-table mail settings enable notifications, the controller
 * also sends a mail notification after a successful add and/or edit, inside
 * dedicated after_add_success_mail / after_edit_success_mail custom blocks.
 *
 * All redirects target site_url('<table>'), so they resolve inside the
 * configured base URL even when the application runs under a subfolder.
 */
class ControllerGenerator
{
    protected IgniteGenConfig $config;
    protected string $appPath;

    public function __construct(IgniteGenConfig $config, string $appPath)
    {
        $this->config  = $config;
        $this->appPath = $appPath;
    }

    /**
     * @param  string $table
     * @param  array  $schema
     * @param  array  $options Keys: fields (per-field UI config: label, required, searchable),
     *                         mail (per-table mail settings: enabled, recipients, notify_on_add,
     *                         notify_on_edit, subject_add, subject_edit)
     * @return string[]
     */
    public function generate(string $table, array $schema, array $options = []): array
    {
        $studly     = $this->toStudlyCase($table);
        $className  = $studly . 'Controller';
        $modelClass = $studly . 'Model';
        $viewPrefix = strtolower($table);
        $title      = ucwords(str_replace('_', ' ', $table));

        $fieldConfigs = is_array($options['fields'] ?? null) ? $options['fields'] : [];
        $searchable   = [];

        foreach ($schema as $col => $meta) {
            if (! empty($meta['primary_key'])) {
                continue;
            }

            if (! empty($fieldConfigs[$col]['searchable'])) {
                $searchable[] = "'" . $col . "'";
            }
        }

        $mail = $this->resolveMailConfig($options['mail'] ?? []);

        $content = $this->buildContent(
            $className,
            $modelClass,
            $viewPrefix,
            $table,
            $title,
            $searchable,
            $mail
        );

        $filePath  = $this->appPath . '/Controllers/' . $className . '.php';
        $generator = new CodeGenerator();
        $generator->writeWithCustomBlocks($filePath, $content);

        return [$filePath];
    }

    // ----------------------------------------------------------------

    /**
     * @param array<string> $searchable Columns flagged searchable in the UI
     * @param array<string, mixed> $mail Normalized per-table mail settings
     */
    private function buildContent(
        string $className,
        string $modelClass,
        string $viewPrefix,
        string $table,
        string $title,
        array $searchable,
        array $mail
    ): string {
        $start = $this->config->customCodeStart;
        $end   = $this->config->customCodeEnd;

        $searchableList = implode(', ', $searchable);

        $mailerUse = $mail['enabled'] === false
            ? ''
            : "\nuse IgniteGen\\Libraries\\Mail\\Mailer;";

        $mailAddHook  = $this->buildMailHook('after_add_success_mail', $table, $mail, 'add');
        $mailEditHook = $this->buildMailHook('after_edit_success_mail', $table, $mail, 'edit');

        return <<<PHP
<?php

namespace App\Controllers;

use App\Models\\{$modelClass};
use CodeIgniter\Controller;{$mailerUse}

class {$className} extends Controller
{
    protected {$modelClass} \$model;

    /**
     * Columns the generated list page offers as search filters.
     */
    private array \$searchableFields = [{$searchableList}];

    public function __construct()
    {
        \$this->model = new {$modelClass}();
    }

    // ----------------------------------------------------------------
    // List
    // ----------------------------------------------------------------

    public function index(): string
    {
        {$start}:before_list
        {$end}

        \$search = (array) \$this->request->getGet('search');
        \$searchTerms = [];

        foreach (\$this->searchableFields as \$field) {
            \$term = trim((string) (\$search[\$field] ?? ''));

            if (\$term !== '') {
                \$searchTerms[\$field] = \$term;
                \$this->model->orLike(\$field, \$term);
            }
        }

        \$data['rows'] = \$this->model->paginate(25);
        \$data['pager'] = \$this->model->pager;
        \$data['searchTerms'] = \$searchTerms;
        \$data['title'] = '{$title}';

        {$start}:after_list
        {$end}

        return view('{$viewPrefix}/list', \$data);
    }

    // ----------------------------------------------------------------
    // Add
    // ----------------------------------------------------------------

    public function add(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        {$start}:before_add
        {$end}

        if (\$this->request->getMethod() === 'post') {
            \$post = \$this->request->getPost();

            if (\$this->model->insert(\$post)) {
                {$start}:after_add_success
                {$end}{$mailAddHook}
                return redirect()->to(site_url('{$viewPrefix}'))->with('success', 'Record added.');
            }
        }

        \$data['validation'] = \$this->model->errors();
        \$data['title'] = 'Add — {$title}';

        {$start}:after_add
        {$end}

        return view('{$viewPrefix}/add', \$data);
    }

    // ----------------------------------------------------------------
    // Edit
    // ----------------------------------------------------------------

    public function edit(int \$id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        \$data['row'] = \$this->model->find(\$id);

        if (! \$data['row']) {
            return redirect()->to(site_url('{$viewPrefix}'))->with('error', 'Record not found.');
        }

        {$start}:before_edit
        {$end}

        if (\$this->request->getMethod() === 'post') {
            \$post = \$this->request->getPost();

            if (\$this->model->update(\$id, \$post)) {
                {$start}:after_edit_success
                {$end}{$mailEditHook}
                return redirect()->to(site_url('{$viewPrefix}'))->with('success', 'Record updated.');
            }
        }

        \$data['validation'] = \$this->model->errors();
        \$data['title'] = 'Edit — {$title}';

        {$start}:after_edit
        {$end}

        return view('{$viewPrefix}/edit', \$data);
    }

    // ----------------------------------------------------------------
    // View
    // ----------------------------------------------------------------

    public function view(int \$id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        \$data['row'] = \$this->model->find(\$id);

        if (! \$data['row']) {
            return redirect()->to(site_url('{$viewPrefix}'))->with('error', 'Record not found.');
        }

        {$start}:before_view
        {$end}

        \$data['title'] = '{$title}';

        return view('{$viewPrefix}/view', \$data);
    }

    // ----------------------------------------------------------------
    // Delete
    // ----------------------------------------------------------------

    public function delete(int \$id): \CodeIgniter\HTTP\RedirectResponse
    {
        {$start}:before_delete
        {$end}

        \$this->model->delete(\$id);

        {$start}:after_delete
        {$end}

        return redirect()->to(site_url('{$viewPrefix}'))->with('success', 'Record deleted.');
    }

    {$start}:custom_methods
    // Add your custom controller methods here.
    // This block is preserved on every regeneration.
    {$end}
}
PHP;
    }

    // ----------------------------------------------------------------

    /**
     * Normalize the per-table mail settings from the config store.
     *
     * Returns a fixed-shape array; notify flags default to true and subject
     * templates to sane defaults so the stored config may omit them.
     *
     * @param  array<string, mixed> $raw
     * @return array<string, mixed>
     */
    private function resolveMailConfig(array $raw): array
    {
        $recipients = [];

        foreach (explode(',', (string) ($raw['recipients'] ?? '')) as $entry) {
            $entry = trim($entry);

            if ($entry !== '' && ! in_array($entry, $recipients, true)) {
                $recipients[] = $entry;
            }
        }

        return [
            'enabled'        => (bool) ($raw['enabled'] ?? false),
            'recipients'     => $recipients,
            'notify_on_add'  => array_key_exists('notify_on_add', $raw) ? (bool) $raw['notify_on_add'] : true,
            'notify_on_edit' => array_key_exists('notify_on_edit', $raw) ? (bool) $raw['notify_on_edit'] : true,
            'subject_add'    => (string) ($raw['subject_add'] ?? 'Record added: {table} #{id}'),
            'subject_edit'   => (string) ($raw['subject_edit'] ?? 'Record updated: {table} #{id}'),
        ];
    }

    /**
     * Build the mail notification custom block for one save path.
     *
     * Returns an empty string when notifications are disabled, the specific
     * notify flag is off or no recipient is configured, so those tables emit
     * no mail code at all. The block lives under its own label and is
     * therefore preserved like every other custom block once its marker
     * line is removed (see CodeGenerator::MACHINE_BLOCK_MARKER).
     *
     * @param  array<string, mixed> $mail Normalized per-table mail settings
     */
    private function buildMailHook(string $label, string $table, array $mail, string $kind): string
    {
        $notifyKey = 'notify_on_' . $kind;

        if ($mail['enabled'] === false || $mail[$notifyKey] === false || $mail['recipients'] === []) {
            return '';
        }

        $tableLiteral = var_export($table, true);
        $subject      = var_export((string) $mail['subject_' . $kind], true);
        $recipients   = var_export(array_values($mail['recipients']), true);
        $recordId     = $kind === 'add' ? '$this->model->insertID()' : '$id';

        $lines = [
            $this->config->customCodeStart . ':' . $label,
            CodeGenerator::MACHINE_BLOCK_MARKER,
            'try {',
            '    $recipients = ' . $recipients . ';',
            '    $addresses  = [];',
            '',
            '    foreach ($recipients as $recipient) {',
            '        if (strcasecmp($recipient, \'admin\') === 0) {',
            '            $adminAddr = trim((string) env(\'mail.adminAddr\', (string) env(\'mail.fromAddr\', \'\')));',
            '',
            '            if ($adminAddr === \'\') {',
            "                service('log')->warning(",
            "                    'IgniteGen mail notification skipped: mail.adminAddr is not configured.'",
            '                );',
            '                continue;',
            '            }',
            '',
            '            $recipient = $adminAddr;',
            '        }',
            '',
            '        if (filter_var($recipient, FILTER_VALIDATE_EMAIL) !== false) {',
            '            $addresses[] = $recipient;',
            '        }',
            '    }',
            '',
            '    if ($addresses !== []) {',
            '        $recordId = (string) ' . $recordId . ';',
            '        $subject  = str_replace([\'{table}\', \'{id}\'], [' . $tableLiteral . ', $recordId], ' . $subject . ');',
            '        $bodyText = \'Table: \' . ' . $tableLiteral . ' . \', record ID: \' . $recordId;',
            '        $mailer   = new Mailer();',
            '',
            '        foreach ($addresses as $address) {',
            '            $mailer->to($address);',
            '        }',
            '',
            '        $mailer->subject($subject)',
            '               ->body(\'<p>\' . htmlspecialchars($bodyText, ENT_QUOTES) . \'</p>\', $bodyText)',
            '               ->send();',
            '    }',
            '} catch (\\Throwable $mailError) {',
            '    $mailErrorInfo = isset($mailer) && $mailer instanceof Mailer',
            '        ? $mailer->getError()',
            '        : $mailError->getMessage();',
            '',
            "    service('log')->error(",
            '        \'IgniteGen mail notification failed for table \' . ' . $tableLiteral . ' . \': \' . $mailErrorInfo',
            '    );',
            '}',
            $this->config->customCodeEnd,
        ];

        $indent = str_repeat(' ', 16);

        $body = implode("\n", array_map(
            static fn (string $line): string => $line === '' ? '' : $indent . $line,
            $lines
        ));

        return "\n" . $body . "\n";
    }

    private function toStudlyCase(string $value): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value)));
    }
}
