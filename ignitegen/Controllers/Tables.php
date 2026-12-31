<?php

namespace IgniteGen\Controllers;

use CodeIgniter\Controller;
use IgniteGen\Libraries\ConfigStore;

/**
 * Tables Controller
 *
 * Lists database tables and manages per-table code-generation configuration.
 */
class Tables extends Controller
{
    // BEGIN CUSTOM:tables_properties
    // END CUSTOM:tables_properties

    private const ALLOWED_PAGES = ['list', 'add', 'edit', 'view'];

    private const ALLOWED_INPUT_TYPES = ['text', 'number', 'email', 'textarea', 'select', 'date', 'file'];

    private const DEFAULT_MAIL_SUBJECT_ADD = 'Record added: {table} #{id}';

    private const DEFAULT_MAIL_SUBJECT_EDIT = 'Record updated: {table} #{id}';

    private const MAX_MAIL_SUBJECT_LENGTH = 120;

    private const MAX_MAIL_RECIPIENTS_LENGTH = 500;

    /**
     * Strip CR/LF and other control characters, then trim.
     */
    private function sanitizeValue(?string $value): string
    {
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', (string) ($value ?? '')) ?? '';

        return trim($value);
    }

    /**
     * Normalize a field label for storage and generated-code emission.
     *
     * Labels are written into generated PHP and view markup, so anything
     * that could carry markup or code — angle brackets, control characters
     * and characters outside a plain-text repertoire — is stripped before
     * the value reaches the config store.
     */
    private function sanitizeLabel(?string $value): string
    {
        $value = $this->sanitizeValue($value);

        return preg_replace(
            "/[^\p{L}\p{N} _.,:;!?()'\-&%\/]/u",
            '',
            $value
        ) ?? '';
    }

    public function index(): string
    {
        $tables = [];

        try {
            $db     = \Config\Database::connect();
            $result = $db->query('SHOW TABLES');

            foreach ($result->getResultArray() as $row) {
                $tableName = array_values($row)[0];
                $countRow  = $db->query('SELECT COUNT(*) AS cnt FROM ' . $db->escapeIdentifiers($tableName))
                               ->getRowArray();

                $tables[] = [
                    'name'  => $tableName,
                    'count' => (int) ($countRow['cnt'] ?? 0),
                ];
            }
        } catch (\Throwable $e) {
            // No DB connection yet — pass empty list and let the view handle it.
        }

        return view('IgniteGen\Views\pages\tables', [
            'title'  => 'Tables',
            'tables' => $tables,
        ]);
    }

    public function configure(string $table): string
    {
        $config = ConfigStore::get('tables.' . $table, []);

        // BEGIN CUSTOM:tables_configure_before
        // END CUSTOM:tables_configure_before

        return view('IgniteGen\Views\pages\tables_configure', [
            'title'  => 'Configure — ' . $table,
            'table'  => $table,
            'config' => $config,
        ]);
    }

    public function save(string $table): \CodeIgniter\HTTP\RedirectResponse
    {
        $table = $this->sanitizeValue($table);

        if ($table === '' || preg_match('/^[A-Za-z0-9_]+$/', $table) !== 1) {
            return redirect()
                ->to(site_url('ignitegen/tables'))
                ->with('error', 'Invalid table name.');
        }

        $postedPages = $this->request->getPost('pages');
        $postedPages = is_array($postedPages) ? $postedPages : [];

        $postedFields = $this->request->getPost('fields');
        $postedFields = is_array($postedFields) ? $postedFields : [];

        $pages = [];

        foreach ($postedPages as $page) {
            $page = $this->sanitizeValue((string) $page);

            if (! in_array($page, self::ALLOWED_PAGES, true)) {
                return redirect()
                    ->to(site_url('ignitegen/tables/' . $table))
                    ->withInput()
                    ->with('error', 'Invalid page type "' . $page . '".');
            }

            if (! in_array($page, $pages, true)) {
                $pages[] = $page;
            }
        }

        $fields = [];

        foreach ($postedFields as $fieldName => $fieldConfig) {
            $fieldName = $this->sanitizeValue((string) $fieldName);

            if ($fieldName === '' || preg_match('/^[A-Za-z0-9_]+$/', $fieldName) !== 1) {
                return redirect()
                    ->to(site_url('ignitegen/tables/' . $table))
                    ->withInput()
                    ->with('error', 'Invalid field name.');
            }

            if (! is_array($fieldConfig)) {
                return redirect()
                    ->to(site_url('ignitegen/tables/' . $table))
                    ->withInput()
                    ->with('error', 'Malformed field configuration.');
            }

            $inputType = $this->sanitizeValue((string) ($fieldConfig['input_type'] ?? ''));

            if (! in_array($inputType, self::ALLOWED_INPUT_TYPES, true)) {
                return redirect()
                    ->to(site_url('ignitegen/tables/' . $table))
                    ->withInput()
                    ->with('error', 'Invalid input type for field "' . $fieldName . '".');
            }

            $fields[$fieldName] = [
                'name'       => $fieldName,
                'label'      => $this->sanitizeLabel((string) ($fieldConfig['label'] ?? '')),
                'input_type' => $inputType,
                'required'   => array_key_exists('required', $fieldConfig),
                'searchable' => array_key_exists('searchable', $fieldConfig),
            ];
        }

        $mail = $this->buildMailConfig();

        if (is_string($mail)) {
            return redirect()
                ->to(site_url('ignitegen/tables/' . $table))
                ->withInput()
                ->with('error', $mail);
        }

        $config = [
            'pages'         => $pages,
            'fields'        => $fields,
            'requireLogin'  => (bool) $this->request->getPost('requireLogin'),
            'mail'          => $mail,
        ];

        ConfigStore::set('tables.' . $table, $config);

        // BEGIN CUSTOM:tables_save_after
        // END CUSTOM:tables_save_after

        return redirect()
            ->to(site_url('ignitegen/tables'))
            ->with('success', 'Configuration for "' . $table . '" saved.');
    }

    /**
     * Read and validate the mail notification settings of the posted form.
     *
     * Returns the normalized mail config array, or an error message string
     * when the posted values are invalid.
     *
     * @return array<string, mixed>|string
     */
    private function buildMailConfig(): array|string
    {
        $enabled = $this->request->getPost('mail_enabled') !== null;

        $recipientsRaw = $this->sanitizeValue((string) $this->request->getPost('mail_recipients'));

        if (strlen($recipientsRaw) > self::MAX_MAIL_RECIPIENTS_LENGTH) {
            return 'The mail recipients list is too long.';
        }

        $recipients = [];

        foreach (explode(',', $recipientsRaw) as $entry) {
            $entry = trim($entry);

            if ($entry === '' || in_array($entry, $recipients, true)) {
                continue;
            }

            if (strcasecmp($entry, 'admin') !== 0 && ! $this->isValidEmail($entry)) {
                return 'Invalid recipient address "' . $entry . '".';
            }

            $recipients[] = $entry;
        }

        if ($enabled && $recipients === []) {
            return 'Add at least one recipient (email address or "admin") to enable mail notifications.';
        }

        $subjectAdd  = $this->sanitizeValue((string) $this->request->getPost('mail_subject_add'));
        $subjectEdit = $this->sanitizeValue((string) $this->request->getPost('mail_subject_edit'));

        foreach (['add' => $subjectAdd, 'edit' => $subjectEdit] as $kind => $subject) {
            if (strlen($subject) > self::MAX_MAIL_SUBJECT_LENGTH) {
                return 'The mail subject template for ' . $kind . ' is too long.';
            }
        }

        return [
            'enabled'       => (bool) $enabled,
            'recipients'    => implode(', ', $recipients),
            'notify_on_add'  => $this->request->getPost('mail_notify_add') !== null,
            'notify_on_edit' => $this->request->getPost('mail_notify_edit') !== null,
            'subject_add'  => $subjectAdd !== '' ? $subjectAdd : self::DEFAULT_MAIL_SUBJECT_ADD,
            'subject_edit' => $subjectEdit !== '' ? $subjectEdit : self::DEFAULT_MAIL_SUBJECT_EDIT,
        ];
    }

    /**
     * Validate a single email address with the CodeIgniter valid_email rule.
     */
    private function isValidEmail(string $address): bool
    {
        $validation = service('validation');
        $validation->reset();

        $validation->setRules(['address' => 'valid_email']);

        return $validation->run(['address' => $address]);
    }
}
