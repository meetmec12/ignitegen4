<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * ViewGenerator
 *
 * Generates Bootstrap 5 views for List, Add, Edit and View operations.
 * Field labels and input types saved in the IgniteGen UI drive the markup,
 * and every page carries custom code blocks that survive regeneration.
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
        $pages       = is_array($options['pages'] ?? null) && $options['pages'] !== []
            ? $options['pages'] : ['list', 'add', 'edit', 'view'];
        $fields      = is_array($options['fields'] ?? null) ? $options['fields'] : [];
        $theme       = (string) ($options['theme'] ?? $this->config->defaultTheme);
        $viewDir     = $this->appPath . '/Views/' . strtolower($table);
        $written     = [];
        $primaryKey  = $this->detectPrimaryKey($schema);

        $generator = new CodeGenerator();

        foreach ($pages as $page) {
            $content  = $this->buildView((string) $page, $table, $schema, $fields, $primaryKey);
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

    private function label(array $fields, string $col): string
    {
        $label = trim((string) ($this->fieldConfig($fields, $col)['label'] ?? ''));

        return addcslashes($label !== '' ? $label : ucwords(str_replace('_', ' ', $col)), "'\\");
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

    private function buildView(
        string $page,
        string $table,
        array $schema,
        array $fields,
        string $primaryKey
    ): string {
        $title = ucfirst($page) . ' — ' . ucwords(str_replace('_', ' ', $table));

        return match ($page) {
            'list'  => $this->buildList($table, $schema, $fields, $title),
            'add'   => $this->buildForm($table, $schema, $fields, $title, 'add', $primaryKey),
            'edit'  => $this->buildForm($table, $schema, $fields, $title, 'edit', $primaryKey),
            'view'  => $this->buildViewPage($table, $schema, $fields, $title, $primaryKey),
            default => "<?php /* {$page} view for {$table} */ ?>\n",
        };
    }

    private function buildList(string $table, array $schema, array $fields, string $title): string
    {
        $routeBase   = strtolower($table);
        $headers     = '';
        $cells       = '';
        $searchForm  = '';
        $searchables = [];

        foreach ($schema as $col => $meta) {
            $headers .= "                    <th>" . $this->label($fields, $col) . "</th>\n";
            $cells   .= "                    <td><?= esc(\$row['{$col}']) ?></td>\n";

            if ($this->isSearchable($fields, $col)) {
                $searchables[] = $col;
            }
        }

        if ($searchables !== []) {
            $inputs = '';

            foreach ($searchables as $col) {
                $inputs .= <<<HTML
                <div class="col-md-3">
                    <label class="form-label" for="search_{$col}">{$this->label($fields, $col)}</label>
                    <input type="text" class="form-control" id="search_{$col}"
                           name="search[{$col}]" value="<?= esc(\$searchTerms['{$col}'] ?? '') ?>">
                </div>
HTML;
            }

            $searchForm = <<<HTML

<form action="/{$routeBase}" method="get" class="row g-2 mb-3">
{$inputs}
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-outline-primary">Search</button>
                    <a href="/{$routeBase}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
HTML;
        }

        $before = $this->block('before_table');
        $after  = $this->block('after_table');

        return <<<PHP
<?= \$this->extend('layouts/main') ?>
<?= \$this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><?= esc(\$title ?? '{$title}') ?></h2>
    <a href="/{$routeBase}/add" class="btn btn-primary">Add New</a>
</div>
{$searchForm}
{$before}

<div class="table-responsive">
    <table class="table table-bordered table-hover datatable">
        <thead class="table-dark">
            <tr>
{$headers}                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (\$rows as \$row): ?>
            <tr>
{$cells}                <td>
                    <a href="/{$routeBase}/view/<?= \$row['{$this->detectPrimaryKey($schema)}'] ?>" class="btn btn-sm btn-info">View</a>
                    <a href="/{$routeBase}/edit/<?= \$row['{$this->detectPrimaryKey($schema)}'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="/{$routeBase}/delete/<?= \$row['{$this->detectPrimaryKey($schema)}'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this record?')">Delete</a>
                </td>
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

    private function buildForm(
        string $table,
        array $schema,
        array $fields,
        string $title,
        string $mode,
        string $primaryKey
    ): string {
        $routeBase = strtolower($table);
        $fieldsMarkup = '';

        foreach ($schema as $col => $meta) {
            if ($col === $primaryKey || ! empty($meta['primary_key'])) {
                continue;
            }

            $label    = $this->label($fields, $col);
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

        $action = $mode === 'edit' ? "/{$routeBase}/edit/<?= \$row['{$primaryKey}'] ?>" : "/{$routeBase}/add";
        $before = $this->block('before_form');
        $after  = $this->block('after_form');

        return <<<PHP
<?= \$this->extend('layouts/main') ?>
<?= \$this->section('content') ?>

<h2><?= esc(\$title ?? '{$title}') ?></h2>

{$before}

<form action="{$action}" method="post">
    <?= csrf_field() ?>
    {$fieldsMarkup}

    <button type="submit" class="btn btn-success">Save</button>
    <a href="/{$routeBase}" class="btn btn-secondary">Cancel</a>
</form>

{$after}

<?= \$this->endSection() ?>
PHP;
    }

    private function buildViewPage(
        string $table,
        array $schema,
        array $fields,
        string $title,
        string $primaryKey
    ): string {
        $routeBase = strtolower($table);
        $rows      = '';

        foreach ($schema as $col => $meta) {
            $rows .= <<<HTML

    <tr>
        <th>{$this->label($fields, $col)}</th>
        <td><?= esc(\$row['{$col}'] ?? '') ?></td>
    </tr>
HTML;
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

<a href="/{$routeBase}/edit/<?= \$row['{$primaryKey}'] ?>" class="btn btn-warning">Edit</a>
<a href="/{$routeBase}" class="btn btn-secondary">Back</a>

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
    <link rel="stylesheet" href="/assets/css/app.css">
    {$head}
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="/">IgniteGen 4</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                {$nav}
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/ignitegen">IgniteGen UI</a></li>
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

<script src="/assets/js/app.js"></script>
{$scripts}
</body>
</html>
PHP;
    }
}
