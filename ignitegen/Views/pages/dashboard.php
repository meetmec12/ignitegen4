<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <h5 class="card-title">Database</h5>
                <p class="card-text text-muted">Configure and test your database connection.</p>
                <a href="<?= site_url('ignitegen/project') ?>" class="btn btn-primary btn-sm">Configure</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <h5 class="card-title">Generate Code</h5>
                <p class="card-text text-muted">Select tables and generate CRUD files.</p>
                <a href="<?= site_url('ignitegen/generate') ?>" class="btn btn-success btn-sm">Generate</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-info">
            <div class="card-body">
                <h5 class="card-title">Custom Pages</h5>
                <p class="card-text text-muted">Create non-database-driven pages.</p>
                <a href="<?= site_url('ignitegen/pages') ?>" class="btn btn-info btn-sm">Manage</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
