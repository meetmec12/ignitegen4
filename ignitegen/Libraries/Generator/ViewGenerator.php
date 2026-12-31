<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * ViewGenerator
 *
 * Generates Bootstrap 5 views for the page types selected for a table:
 * List, Add, Edit and View. Field labels and input types saved in the
 * IgniteGen UI drive the markup, and every page carries custom code blocks
 * that survive regeneration.
 *
 * Action links (Add/Edit/View/Delete) are only emitted for page types that
 * are selected for the table, so every rendered link matches a route that
 * RouteGenerator registers for the same selection. Delete actions are
 * rendered as inline POST forms carrying the CSRF token, never as anchors.
 *
 * Every emitted action URL, stylesheet/script tag and redirect target is
 * built with the CI4 URL helpers (site_url()/base_url()), so generated
 * pages keep working when the application is installed under a subfolder
 * base URL instead of the web root.
 *
 * The shared layout (app/Views/layouts/main.php) is also rewritten; the
 * theme stored in the UI is emitted as a data-theme attribute on <html>
 * and is documented as the SCSS build entry for the theme engine.
 */
class ViewGenerator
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
     * @param  array  $schema  Columns from SchemaReader::getColumns()
     * @param  array  $options Keys: pages, fields (per-field UI config), theme
     * @return string[]
     */
    public function generate(string $table, array $schema, array $options = []): array
    {
        $pages      = $this->normalizePages($options['pages'] ?? null);
        $fields     = is_array($options['fields'] ?? null) ? $options['fields'] : [];
        $theme      = (string) ($options['theme'] ?? $this->config->defaultTheme);
        $viewDir    = $this->appPath . '/Views/' . strtolower($table);
        $written    = [];
        $primaryKey = $this->detectPrimaryKey($schema);

        $generator = new CodeGenerator();

        foreach ($pages as $page) {
            $content  = $this->buildView($page, $table, $schema, $fields, $primaryKey, $pages);
            $filePath = $viewDir . '/' . $page . '.php';
            $generator->writeWithCustomBlocks($filePath, $content);
            $written[] = $filePath;
        }

        $layoutPath = $this->generateLayout($theme);
        $written[]  = $layoutPath;

        return $written;
    }

    /**
     * Write the shared layout for the selected theme and return its path.
     */
    public function generateLayout(string $theme): string
    {
        $layoutPath = $this->appPath . '/Views/layouts/main.php';

        (new CodeGenerator())->writeWithCustomBlocks($layoutPath, $this->buildLayout($theme));

        return $layoutPath;
    }

    // ----------------------------------------------------------------

    /**
     * Selected page types, ordered and restricted to the supported set.
     *
     * @param  array<string>|null $pages
     * @return array<string>
     */
    private function normalizePages(?array $pages): array
    {
        $pages = array_values(array_intersect(
            ['list', 'add', 'edit', 'view'],
            array_map('strval', (array) ($pages ?? []))
        ));

        if ($pages === []) {
            $pages = ['list', 'add', 'edit', 'view'];
        }

        return $pages;
    }

    private function detectPrimaryKey(array $schema): string
    {
        foreach ($schema as $col => $meta) {
            if (! empty($meta['primary_key'])) {
                return $col;
            }
        }

        return 'id';
    }

    private function fieldConfig(array $fields, string $col): array
    {
        return isset($fields[$col]) && is_array($fields[$col]) ? $fields[$col] : [];
    }

    /**
     * Raw label text for a column, falling back to the column name.
     */
    private function labelText(array $fields, string $col): string
    {
        $label = trim((string) ($this->fieldConfig($fields, $col)['label'] ?? ''));

        return $label !== '' ? $label : ucwords(str_replace('_', ' ', $col));
    }

    /**
     * HTML-escaped label for emission into generated view markup.
     */
    private function htmlLabel(array $fields, string $col): string
    {
        return htmlspecialchars($this->labelText($fields, $col), ENT_QUOTES, 'UTF-8');
    }

    private function inputType(array $fields, string $col): string
    {
        $type = trim((string) ($this->fieldConfig($fields, $col)['input_type'] ?? ''));

        return $type !== '' ? $type : 'text';
    }

    private function isRequired(array $fields, array $schema, string $col): bool
    {
        $stored = $this->fieldConfig($fields, $col);
        $meta   = $schema[$col] ?? [];

        return ! empty($stored['required'])
            || (! (bool) ($meta['nullable'] ?? true) && ($meta['default'] ?? null) === null);
    }

    private function isSearchable(array $fields, string $col): bool
    {
        return ! empty($this->fieldConfig($fields, $col)['searchable']);
    }

    /**
     * Custom block markers emitted inside generated views are wrapped in
     * PHP islands so they never render as page output.
     */
    private function block(string $label): string
    {
        $start = trim($this->config->customCodeStart, '/ ');
        $end   = trim($this->config->customCodeEnd, '/ ');

        return "<?php // {$start}:{$label} ?>\n<?php // {$end} ?>";
    }

    /**
     * @param  array<string> $pages Page types selected for the table
     */
    private function buildView(
        string $page,
        string $table,
        array $schema,
        array $fields,
        string $primaryKey,
        array $pages
    ): string {
        $title = ucfirst($page) . ' — ' . ucwords(str_replace('_', ' ', $table));

        return match ($page) {
            'list'  => $this->buildList($table, $schema, $fields, $title, $primaryKey, $pages),
            'add'   => $this->buildForm($table, $schema, $fields, $title, 'add', $primaryKey, $pages),
            'edit'  => $this->buildForm($table, $schema, $fields, $title, 'edit', $primaryKey, $pages),
            'view'  => $this->buildViewPage($table, $schema, $fields, $title, $primaryKey, $pages),
            default => "<?php /* {$page} view for {$table} */ ?>\n",
        };
    }

    /**
     * @param  array<string> $pages
     */
    private function buildList(
        string $table,
        array $schema,
        array $fields,
        string $title,
        string $primaryKey,
        array $pages
    ): string {
        $routeBase   = strtolower($table);
        $headers     = '';
        $cells       = '';
        $searchForm  = '';
        $searchables = [];

        $addPage    = in_array('add', $pages, true);
        $editPage   = in_array('edit', $pages, true);
        $viewPage   = in_array('view', $pages, true);
        $deleteForm = $addPage || $editPage;
        $hasActions = $addPage || $editPage || $viewPage || $deleteForm;

        foreach ($schema as $col => $meta) {
            $headers .= "                    <th>" . $this->htmlLabel($fields, $col) . "</th>\n";
            $cells   .= "                    <td><?= esc(\$row['{$col}']) ?></td>\n";

            if ($this->isSearchable($fields, $col)) {
                $searchables[] = $col;
            }
        }

        if ($searchables !== []) {
            $inputs = '';

            foreach ($searchables as $col) {
                $label = $this->htmlLabel($fields, $col);

                $inputs .= <<<HTML
                <div class="col-md-3">
                    <label class="form-label" for="search_{$col}">{$label}</label>
                    <input type="text" class="form-control" id="search_{$col}"
                           name="search[{$col}]" value="<?= esc(\$searchTerms['{$col}'] ?? '') ?>">
                </div>
HTML;
            }

            $searchForm = <<<HTML

<form action="<?= site_url('{$routeBase}') ?>" method="get" class="row g-2 mb-3">
{$inputs}
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-outline-primary">Search</button>
                    <a href="<?= site_url('{$routeBase}') ?>" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
HTML;
        }

        $addButton = $addPage
            ? "<a href=\"<?= site_url('{$routeBase}/add') ?>\" class=\"btn btn-primary\">Add New</a>"
            : '';

        $headerCell = $hasActions ? "                <th>Actions</th>\n" : '';

        $actions = '';

        if ($viewPage) {
            $actions .= <<<HTML
                    <a href="<?= site_url('{$routeBase}/view/' . \$row['{$primaryKey}']) ?>" class="btn btn-sm btn-info">View</a>
HTML;
        }

        if ($editPage) {
            $actions .= ($actions !== '' ? "\n" : '') . <<<HTML
                    <a href="<?= site_url('{$routeBase}/edit/' . \$row['{$primaryKey}']) ?>" class="btn btn-sm btn-warning">Edit</a>
HTML;
        }

        if ($deleteForm) {
            $actions .= ($actions !== '' ? "\n" : '') . <<<HTML
                    <form action="<?= site_url('{$routeBase}/delete/' . \$row['{$primaryKey}']) ?>" method="post" class="d-inline"
                          onsubmit="return confirm('Delete this record?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
HTML;
        }

        $actionCell = $hasActions
            ? <<<HTML

                <td>
{$actions}
                </td>
HTML
            : '';

        $before = $this->block('before_table');
        $after  = $this->block('after_table');

        return <<<PHP
<?= \$this->extend('layouts/main') ?>
<?= \$this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><?= esc(\$title ?? '{$title}') ?></h2>
    {$addButton}
</div>
{$searchForm}
{$before}

<div class="table-responsive">
    <table class="table table-bordered table-hover datatable">
        <thead class="table-dark">
            <tr>
{$headers}{$headerCell}            </tr>
        </thead>
        <tbody>
            <?php foreach (\$rows as \$row): ?>
            <tr>
{$cells}{$actionCell}
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= \$pager->links() ?>

{$after}

<?= \$this->endSection() ?>
PHP;
    }

    /**
     * @param  array<string> $pages
     */
    private function buildForm(
        string $table,
        array $schema,
        array $fields,
        string $title,
        string $mode,
        string $primaryKey,
        array $pages
    ): string {
        $routeBase    = strtolower($table);
        $listPage     = in_array('list', $pages, true);
        $fieldsMarkup = '';

        foreach ($schema as $col => $meta) {
            if ($col === $primaryKey || ! empty($meta['primary_key'])) {
                continue;
            }

            // Timestamp columns are maintained by the model, not by forms.
            if (in_array($col, ['created_at', 'updated_at'], true)) {
                continue;
            }

            $label    = $this->htmlLabel($fields, $col);
            $type     = $this->inputType($fields, $col);
            $required = $this->isRequired($fields, $schema, $col) ? ' required' : '';
            $value    = $mode === 'edit'
                ? "<?= esc(old('{$col}', \$row['{$col}'] ?? '')) ?>"
                : "<?= esc(old('{$col}')) ?>";

            $control = match ($type) {
                'textarea' => "<textarea class=\"form-control\" id=\"{$col}\" name=\"{$col}\" rows=\"4\"{$required}>{$value}</textarea>",
                'select'   => "<select class=\"form-select\" id=\"{$col}\" name=\"{$col}\"{$required}>\n"
                    . "                        <option value=\"\">-- {$label} --</option>\n"
                    . "                        " . $this->block('field_options_' . $col) . "\n"
                    . "                    </select>",
                default    => "<input type=\"{$type}\" class=\"form-control\" id=\"{$col}\" name=\"{$col}\" value=\"{$value}\"{$required}>",
            };

            $fieldsMarkup .= <<<HTML

    <div class="mb-3">
        <label for="{$col}" class="form-label">{$label}</label>
        {$control}
    </div>
HTML;
        }

        $action = $mode === 'edit'
            ? "<?= site_url('{$routeBase}/edit/' . \$row['{$primaryKey}']) ?>"
            : "<?= site_url('{$routeBase}/add') ?>";
        $before = $this->block('before_form');
        $after  = $this->block('after_form');

        $cancel = $listPage
            ? "    <a href=\"<?= site_url('{$routeBase}') ?>\" class=\"btn btn-secondary\">Cancel</a>"
            : '';

        return <<<PHP
<?= \$this->extend('layouts/main') ?>
<?= \$this->section('content') ?>

<h2><?= esc(\$title ?? '{$title}') ?></h2>

{$before}

<form action="{$action}" method="post">
    <?= csrf_field() ?>
    {$fieldsMarkup}

    <button type="submit" class="btn btn-success">Save</button>
{$cancel}
</form>

{$after}

<?= \$this->endSection() ?>
PHP;
    }

    /**
     * @param  array<string> $pages
     */
    private function buildViewPage(
        string $table,
        array $schema,
        array $fields,
        string $title,
        string $primaryKey,
        array $pages
    ): string {
        $routeBase = strtolower($table);
        $listPage  = in_array('list', $pages, true);
        $editPage  = in_array('edit', $pages, true);
        $rows      = '';

        foreach ($schema as $col => $meta) {
            $label = $this->htmlLabel($fields, $col);

            $rows .= <<<HTML

    <tr>
        <th>{$label}</th>
        <td><?= esc(\$row['{$col}'] ?? '') ?></td>
    </tr>
HTML;
        }

        $actions = '';

        if ($editPage) {
            $actions .= "<a href=\"<?= site_url('{$routeBase}/edit/' . \$row['{$primaryKey}']) ?>\" class=\"btn btn-warning\">Edit</a>";
        }

        if ($listPage) {
            $actions .= ($actions !== '' ? "\n" : '')
                . "<a href=\"<?= site_url('{$routeBase}') ?>\" class=\"btn btn-secondary\">Back</a>";
        }

        $before = $this->block('before_detail');
        $after  = $this->block('after_detail');

        return <<<PHP
<?= \$this->extend('layouts/main') ?>
<?= \$this->section('content') ?>

<h2><?= esc(\$title ?? '{$title}') ?></h2>

{$before}

<table class="table table-bordered">
    <tbody>{$rows}
    </tbody>
</table>

{$actions}

{$after}

<?= \$this->endSection() ?>
PHP;
    }

    private function buildLayout(string $theme): string
    {
        $theme = preg_replace('/[^A-Za-z0-9_-]/', '', $theme) ?: 'default';

        $head    = $this->block('layout_head');
        $nav     = $this->block('layout_nav');
        $scripts = $this->block('layout_scripts');

        return <<<PHP
<!DOCTYPE html>
<html lang="en" data-theme="{$theme}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(\$title ?? 'IgniteGen 4') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    {$head}
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">IgniteGen 4</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                {$nav}
                <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('ignitegen') ?>">IgniteGen UI</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid py-4">

    <?php if (session()->has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->has('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= \$this->renderSection('content') ?>

</div>

<script src="<?= base_url('assets/js/app.js') ?>"></script>
{$scripts}
</body>
</html>
PHP;
    }
}
