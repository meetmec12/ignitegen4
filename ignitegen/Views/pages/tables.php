<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<?= view('IgniteGen\Views\partials\flash') ?>

<?php if (empty($tables)): ?>
    <div class="alert alert-warning">
        No tables found. Configure and save your database connection first.
    </div>
<?php else: ?>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Table Name</th>
                <th class="text-end">Row Count</th>
                <th class="text-center" style="width:140px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tables as $tbl): ?>
            <tr>
                <td><?= esc($tbl['name']) ?></td>
                <td class="text-end"><?= number_format($tbl['count']) ?></td>
                <td class="text-center">
                    <a href="<?= esc(site_url('ignitegen/tables/configure/' . $tbl['name'])) ?>"
                       class="btn btn-sm btn-outline-primary">Configure</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?= $this->endSection() ?>
