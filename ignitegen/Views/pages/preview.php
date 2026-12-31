<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<?= view('IgniteGen\Views\partials\flash') ?>

<?php if ($table === ''): ?>
    <div class="alert alert-warning">
        No table selected. Pick a table from the Tables screen first.
    </div>
<?php elseif (empty($schema)): ?>
    <div class="alert alert-warning">
        Could not read columns for <code><?= esc($table) ?></code> — check your database connection.
    </div>
<?php else: ?>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Column</th>
                <th>Type</th>
                <th>Null</th>
                <th>Key</th>
                <th>Default</th>
                <th>Extra</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($schema as $column): ?>
            <tr>
                <?php foreach (['name', 'type', 'nullable', 'key', 'default', 'extra'] as $field): ?>
                    <?php $value = is_array($column) ? ($column[$field] ?? '') : ($column->{$field} ?? ''); ?>
                    <td><?= esc((string) ($value === null ? '' : $value)) ?></td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?= $this->endSection() ?>
