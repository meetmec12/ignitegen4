<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<?= view('IgniteGen\Views\partials\flash') ?>

<div class="card" style="max-width:640px;">
    <div class="card-header fw-semibold">Database Connection</div>
    <div class="card-body">

        <div id="test-result" class="d-none mb-3"></div>

        <form id="project-form" action="<?= site_url('ignitegen/project/save') ?>"
              method="post" data-test-url="<?= esc(site_url('ignitegen/project/test')) ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="host" class="form-label">Host</label>
                <input type="text" class="form-control" id="host" name="host"
                       value="localhost" required>
            </div>

            <div class="mb-3">
                <label for="database" class="form-label">Database</label>
                <input type="text" class="form-control" id="database" name="database" required>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>

            <div class="mb-4">
                <label for="port" class="form-label">Port</label>
                <input type="number" class="form-control" id="port" name="port"
                       value="3306" min="1" max="65535" required>
            </div>

            <div class="d-flex gap-2">
                <button type="button" id="btn-test" class="btn btn-outline-secondary">
                    Test Connection
                </button>
                <button type="submit" class="btn btn-primary">
                    Save Configuration
                </button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('btn-test').addEventListener('click', function () {
    var resultEl = document.getElementById('test-result');
    var btn      = this;

    var payload = new URLSearchParams({
        host:     document.getElementById('host').value,
        database: document.getElementById('database').value,
        username: document.getElementById('username').value,
        password: document.getElementById('password').value,
        port:     document.getElementById('port').value,
        <?= csrf_token() ?>: '<?= csrf_hash() ?>',
    });

    btn.disabled = true;
    btn.textContent = 'Testing…';
    resultEl.className = 'd-none mb-3';

    fetch(document.getElementById('project-form').dataset.testUrl, {
        method:  'POST',
        headers: {
            'Content-Type':  'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN':  '<?= csrf_hash() ?>',
        },
        body:    payload.toString(),
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        resultEl.className = 'alert mb-3 ' + (data.success ? 'alert-success' : 'alert-danger');
        resultEl.textContent = data.message;
    })
    .catch(function () {
        resultEl.className = 'alert alert-danger mb-3';
        resultEl.textContent = 'Request failed. Check console for details.';
    })
    .finally(function () {
        btn.disabled    = false;
        btn.textContent = 'Test Connection';
    });
});
</script>
<?= $this->endSection() ?>
