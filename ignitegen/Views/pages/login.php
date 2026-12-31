<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<?= view('IgniteGen\Views\partials\flash') ?>

<div class="card mx-auto" style="max-width:420px;">
    <div class="card-header fw-semibold">Enter Access Key</div>
    <div class="card-body">

        <p class="card-text text-muted small">
            This UI is protected by an access key. Enter the value configured
            as <code>ignitegen.adminKey</code> in your environment to continue.
        </p>

        <form action="<?= site_url('ignitegen/login') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="admin_key" class="form-label">Access Key</label>
                <input type="password" class="form-control" id="admin_key"
                       name="admin_key" autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn btn-primary">Sign In</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
