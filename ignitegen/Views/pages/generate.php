<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<form action="<?= site_url('ignitegen/generate/run') ?>" method="post">
    <?= csrf_field() ?>

    <div class="card mb-4">
        <div class="card-header">Select Tables</div>
        <div class="card-body">
            <?php if (empty($tables)): ?>
                <p class="text-muted">No tables found. Configure your database connection first.</p>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($tables as $table): ?>
                    <div class="col-md-3 mb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tables[]"
                                   value="<?= esc($table) ?>" id="tbl_<?= esc($table) ?>">
                            <label class="form-check-label" for="tbl_<?= esc($table) ?>">
                                <?= esc($table) ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Pages to Generate</div>
        <div class="card-body d-flex gap-4">
            <?php foreach (['list', 'add', 'edit', 'view'] as $page): ?>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="pages[]"
                       value="<?= $page ?>" id="page_<?= $page ?>" checked>
                <label class="form-check-label" for="page_<?= $page ?>">
                    <?= ucfirst($page) ?>
                </label>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="submit" class="btn btn-success" <?= empty($tables) ? 'disabled' : '' ?>>
        Generate
    </button>
</form>

<?= $this->endSection() ?>
