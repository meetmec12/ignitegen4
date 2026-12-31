<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<?= view('IgniteGen\Views\partials\flash') ?>

<div class="mb-3">
    <a href="<?= site_url('ignitegen/pages/create') ?>" class="btn btn-primary">New Page</a>
</div>

<?php if (empty($pages)): ?>
    <p class="text-muted">No custom pages defined yet.</p>
<?php else: ?>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Route</th>
                <th>Controller Class</th>
                <th>Description</th>
                <th class="text-center" style="width:140px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pages as $id => $page): ?>
            <tr>
                <td><?= esc($page['name'] ?? '') ?></td>
                <td><code><?= esc($page['route'] ?? '') ?></code></td>
                <td><?= esc($page['controller_class'] ?? '') ?></td>
                <td><?= esc($page['description'] ?? '') ?></td>
                <td class="text-center">
                    <a href="<?= esc(site_url('ignitegen/pages/edit/' . (int) $id)) ?>"
                       class="btn btn-sm btn-outline-primary me-1">Edit</a>
                    <form action="<?= esc(site_url('ignitegen/pages/delete/' . (int) $id)) ?>"
                          method="post" class="d-inline"
                          onsubmit="return confirm('Delete this page?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?= $this->endSection() ?>
