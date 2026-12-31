<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * ViewGenerator
 *
 * Generates Bootstrap 5 views for List, Add, Edit, View, and Delete operations.
 * Each view extends the application layout and respects custom code blocks.
 */
class ViewGenerator
{
    protected IgniteGenConfig $config;
    protected string $outputPath;

    public function __construct(IgniteGenConfig $config, string $outputPath)
    {
        $this->config     = $config;
        $this->outputPath = $outputPath;
    }

    /**
     * @param  string $table
     * @param  array  $schema  Columns from SchemaReader::getColumns()
     * @param  array  $options Keys: pages (array of 'list','add','edit','view','delete')
     * @return string[]
     */
    public function generate(string $table, array $schema, array $options = []): array
    {
        $pages  = $options['pages'] ?? ['list', 'add', 'edit', 'view'];
        $dir    = $this->outputPath . '/app/Views/' . strtolower($table);
        $written = [];

        $generator = new CodeGenerator();

        foreach ($pages as $page) {
            $content  = $this->buildView($page, $table, $schema);
            $filePath = $dir . '/' . $page . '.php';
            $generator->writeWithCustomBlocks($filePath, $content);
            $written[] = $filePath;
        }

        return $written;
    }

    // ----------------------------------------------------------------

    private function buildView(string $page, string $table, array $schema): string
    {
        $title  = ucfirst($page) . ' — ' . ucwords(str_replace('_', ' ', $table));
        $start  = $this->config->customCodeStart;
        $end    = $this->config->customCodeEnd;

        return match ($page) {
            'list'  => $this->buildList($table, $schema, $title, $start, $end),
            'add'   => $this->buildForm($table, $schema, $title, $start, $end, 'add'),
            'edit'  => $this->buildForm($table, $schema, $title, $start, $end, 'edit'),
            'view'  => $this->buildViewPage($table, $schema, $title, $start, $end),
            default => "<?php /* {$page} view for {$table} */ ?>\n",
        };
    }

    private function buildList(string $table, array $schema, string $title, string $start, string $end): string
    {
        $routeBase = strtolower($table);
        $headers   = '';
        $cells     = '';

        foreach ($schema as $col => $meta) {
            $headers .= "                    <th>" . ucwords(str_replace('_', ' ', $col)) . "</th>\n";
            $cells   .= "                    <td><?= esc(\$row['{$col}']) ?></td>\n";
        }

        return <<<PHP
<?= \$this->extend('layouts/main') ?>
<?= \$this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>{$title}</h2>
    <a href="/{$routeBase}/add" class="btn btn-primary">Add New</a>
</div>

{$start}:before_table
{$end}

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
                    <a href="/{$routeBase}/view/<?= \$row['id'] ?>" class="btn btn-sm btn-info">View</a>
                    <a href="/{$routeBase}/edit/<?= \$row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="/{$routeBase}/delete/<?= \$row['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this record?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= \$pager->links() ?>

{$start}:after_table
{$end}

<?= \$this->endSection() ?>
PHP;
    }

    private function buildForm(string $table, array $schema, string $title, string $start, string $end, string $mode): string
    {
        $routeBase = strtolower($table);
        $fields    = '';

        foreach ($schema as $col => $meta) {
            if (! empty($meta['primary_key'])) continue;

            $label  = ucwords(str_replace('_', ' ', $col));
            $value  = $mode === 'edit' ? "<?= esc(old('{$col}', \$row['{$col}'])) ?>" : "<?= esc(old('{$col}')) ?>";
            $fields .= <<<HTML

    <div class="mb-3">
        <label for="{$col}" class="form-label">{$label}</label>
        <input type="text" class="form-control" id="{$col}" name="{$col}" value="{$value}">
    </div>
HTML;
        }

        $action = $mode === 'edit' ? "/{$routeBase}/edit/<?= \$row['id'] ?>" : "/{$routeBase}/add";

        return <<<PHP
<?= \$this->extend('layouts/main') ?>
<?= \$this->section('content') ?>

<h2>{$title}</h2>

{$start}:before_form
{$end}

<form action="{$action}" method="post">
    <?= csrf_field() ?>
    {$fields}

    <button type="submit" class="btn btn-success">Save</button>
    <a href="/{$routeBase}" class="btn btn-secondary">Cancel</a>
</form>

{$start}:after_form
{$end}

<?= \$this->endSection() ?>
PHP;
    }

    private function buildViewPage(string $table, array $schema, string $title, string $start, string $end): string
    {
        $routeBase = strtolower($table);
        $fields    = '';

        foreach ($schema as $col => $meta) {
            $label   = ucwords(str_replace('_', ' ', $col));
            $fields .= <<<HTML

    <tr>
        <th>{$label}</th>
        <td><?= esc(\$row['{$col}']) ?></td>
    </tr>
HTML;
        }

        return <<<PHP
<?= \$this->extend('layouts/main') ?>
<?= \$this->section('content') ?>

<h2>{$title}</h2>

{$start}:before_detail
{$end}

<table class="table table-bordered">
    <tbody>
        {$fields}
    </tbody>
</table>

<a href="/{$routeBase}/edit/<?= \$row['id'] ?>" class="btn btn-warning">Edit</a>
<a href="/{$routeBase}" class="btn btn-secondary">Back</a>

{$start}:after_detail
{$end}

<?= \$this->endSection() ?>
PHP;
    }
}
