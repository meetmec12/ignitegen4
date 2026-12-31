<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<?= view('IgniteGen\Views\partials\flash') ?>

<?php
    $isEdit    = ($action === 'edit');
    $formAction = $isEdit
        ? site_url('ignitegen/pages/update/' . (int) $id)
        : site_url('ignitegen/pages/store');
?>

<div class="card" style="max-width:640px;">
    <div class="card-header fw-semibold">
        <?= $isEdit ? 'Edit Custom Page' : 'New Custom Page' ?>
    </div>
    <div class="card-body">

        <form action="<?= esc($formAction) ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="name" class="form-label">Page Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name"
                       value="<?= esc(old('name', $page['name'] ?? '')) ?>" required>
            </div>

            <div class="mb-3">
                <label for="route" class="form-label">Route <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="route" name="route"
                       placeholder="/mypage"
                       value="<?= esc(old('route', $page['route'] ?? '')) ?>" required>
            </div>

            <div class="mb-3">
                <label for="controller_class" class="form-label">
                    Controller Class Name <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="controller_class"
                       name="controller_class"
                       value="<?= esc(old('controller_class', $page['controller_class'] ?? '')) ?>" required>
            </div>

            <div class="mb-4">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description"
                          rows="3"><?= esc(old('description', $page['description'] ?? '')) ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? 'Update Page' : 'Create Page' ?>
                </button>
                <a href="<?= site_url('ignitegen/pages') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>
