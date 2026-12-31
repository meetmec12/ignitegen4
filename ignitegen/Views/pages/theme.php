<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<?= view('IgniteGen\Views\partials\flash') ?>

<form action="<?= site_url('ignitegen/theme/save') ?>" method="post">
    <?= csrf_field() ?>

    <div class="row g-3 mb-4">
        <?php foreach ($themes as $theme): ?>
        <?php $isActive = ($current === $theme['id']); ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label for="theme_<?= esc($theme['id']) ?>" style="cursor:pointer;" class="d-block h-100">
                <div class="card h-100 <?= $isActive ? 'border-primary border-2' : '' ?>">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <input class="form-check-input mt-0" type="radio"
                                   name="theme"
                                   id="theme_<?= esc($theme['id']) ?>"
                                   value="<?= esc($theme['id']) ?>"
                                   <?= $isActive ? 'checked' : '' ?>>
                            <span class="fw-semibold"><?= esc($theme['name']) ?></span>
                            <?php if ($isActive): ?>
                                <span class="badge bg-primary ms-auto">Active</span>
                            <?php endif; ?>
                        </div>
                        <?php if (! empty($theme['description'])): ?>
                            <p class="card-text text-muted small mb-0">
                                <?= esc($theme['description']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </label>
        </div>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn btn-primary">Save Theme</button>

</form>

<?= $this->endSection() ?>
