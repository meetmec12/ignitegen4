<?= $this->extend('IgniteGen\Views\layouts\ignitegen') ?>
<?= $this->section('content') ?>

<?= view('IgniteGen\Views\partials\flash') ?>

<form action="<?= esc(site_url('ignitegen/tables/' . $table)) ?>" method="post">
    <?= csrf_field() ?>

    <?php
        // Pages checkboxes
        $selectedPages = $config['pages'] ?? [];
    ?>

    <div class="card mb-4">
        <div class="card-header fw-semibold">Pages to Generate</div>
        <div class="card-body d-flex flex-wrap gap-4">
            <?php foreach (['list' => 'List', 'add' => 'Add', 'edit' => 'Edit', 'view' => 'View'] as $val => $label): ?>
            <div class="form-check">
                <input class="form-check-input" type="checkbox"
                       name="pages[]" value="<?= $val ?>"
                       id="page_<?= $val ?>"
                       <?= in_array($val, $selectedPages, true) ? 'checked' : '' ?>>
                <label class="form-check-label" for="page_<?= $val ?>"><?= $label ?></label>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold">Access Control</div>
        <div class="card-body">
            <div class="form-check">
                <?php $requireLogin = array_key_exists('requireLogin', $config) ? (bool) $config['requireLogin'] : true; ?>
                <input class="form-check-input" type="checkbox"
                       name="requireLogin" value="1" id="requireLogin"
                       <?= $requireLogin ? 'checked' : '' ?>>
                <label class="form-check-label" for="requireLogin">
                    Require login for the generated pages of this table
                    (applies the CodeIgniter Shield <code>session</code> filter)
                </label>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold">Mail Notifications</div>
        <div class="card-body">
            <?php
                $mail        = is_array($config['mail'] ?? null) ? $config['mail'] : [];
                $mailEnabled = (bool) ($mail['enabled'] ?? false);

                $recipients = old(
                    'mail_recipients',
                    (string) ($mail['recipients'] ?? '')
                );

                $notifyAdd = array_key_exists('notify_on_add', $mail)
                    ? (bool) $mail['notify_on_add']
                    : true;
                $notifyEdit = array_key_exists('notify_on_edit', $mail)
                    ? (bool) $mail['notify_on_edit']
                    : true;

                $subjectAdd  = old(
                    'mail_subject_add',
                    (string) ($mail['subject_add'] ?? 'Record added: {table} #{id}')
                );
                $subjectEdit = old(
                    'mail_subject_edit',
                    (string) ($mail['subject_edit'] ?? 'Record updated: {table} #{id}')
                );
            ?>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox"
                       name="mail_enabled" value="1" id="mail_enabled"
                       <?= $mailEnabled ? 'checked' : '' ?>>
                <label class="form-check-label" for="mail_enabled">
                    Send a mail notification for this table after a successful add or edit
                </label>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="mail_notify_add" value="1" id="mail_notify_add"
                               <?= $notifyAdd ? 'checked' : '' ?>>
                        <label class="form-check-label" for="mail_notify_add">
                            Notify on add
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="mail_notify_edit" value="1" id="mail_notify_edit"
                               <?= $notifyEdit ? 'checked' : '' ?>>
                        <label class="form-check-label" for="mail_notify_edit">
                            Notify on edit
                        </label>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="mail_recipients">Recipients</label>
                <input type="text" class="form-control" id="mail_recipients"
                       name="mail_recipients" value="<?= esc($recipients) ?>"
                       placeholder="admin, someone@example.com">
                <div class="form-text">
                    Comma-separated email addresses. Use the token
                    <code>admin</code> to notify the default recipient configured as
                    <code>mail.adminAddr</code> in <code>.env</code>.
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="mail_subject_add">Subject template — add</label>
                    <input type="text" class="form-control" id="mail_subject_add"
                           name="mail_subject_add" value="<?= esc($subjectAdd) ?>">
                    <div class="form-text">Placeholders: <code>{table}</code>, <code>{id}</code></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="mail_subject_edit">Subject template — edit</label>
                    <input type="text" class="form-control" id="mail_subject_edit"
                           name="mail_subject_edit" value="<?= esc($subjectEdit) ?>">
                    <div class="form-text">Placeholders: <code>{table}</code>, <code>{id}</code></div>
                </div>
            </div>
        </div>
    </div>

    <?php
        // Attempt to read columns from DB.
        $columns      = [];
        $dbError      = false;
        $savedFields  = $config['fields'] ?? [];

        try {
            $db      = \Config\Database::connect();
            $result  = $db->query('DESCRIBE ' . $db->escapeIdentifiers($table));
            $columns = $result->getResultArray();
        } catch (\Throwable $e) {
            $dbError = true;
        }
    ?>

    <?php if ($dbError): ?>
        <div class="alert alert-warning">
            Could not read table columns — check your database connection.
            Only the pages selection above will be saved.
        </div>
    <?php else: ?>

    <div class="card mb-4">
        <div class="card-header fw-semibold">Field Configuration</div>
        <div class="card-body p-0">
            <table class="table table-bordered table-sm mb-0 align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>Field Name</th>
                        <th>Label</th>
                        <th>Input Type</th>
                        <th class="text-center">Required</th>
                        <th class="text-center">Searchable</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($columns as $col): ?>
                    <?php
                        $fname      = $col['Field'];
                        $saved      = $savedFields[$fname] ?? [];
                        $label      = $saved['label']      ?? ucwords(str_replace('_', ' ', $fname));
                        $inputType  = $saved['input_type'] ?? 'text';
                        $required   = (bool) ($saved['required']   ?? false);
                        $searchable = (bool) ($saved['searchable'] ?? false);
                        $inputTypes = ['text', 'number', 'email', 'textarea', 'select', 'date', 'file'];
                    ?>
                    <tr>
                        <td>
                            <code><?= esc($fname) ?></code>
                            <input type="hidden" name="fields[<?= esc($fname) ?>][name]"
                                   value="<?= esc($fname) ?>">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm"
                                   name="fields[<?= esc($fname) ?>][label]"
                                   value="<?= esc($label) ?>">
                        </td>
                        <td>
                            <select class="form-select form-select-sm"
                                    name="fields[<?= esc($fname) ?>][input_type]">
                                <?php foreach ($inputTypes as $type): ?>
                                <option value="<?= $type ?>"
                                    <?= $inputType === $type ? 'selected' : '' ?>>
                                    <?= ucfirst($type) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input"
                                   name="fields[<?= esc($fname) ?>][required]"
                                   value="1"
                                   <?= $required ? 'checked' : '' ?>>
                        </td>
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input"
                                   name="fields[<?= esc($fname) ?>][searchable]"
                                   value="1"
                                   <?= $searchable ? 'checked' : '' ?>>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php endif; ?>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Save Configuration</button>
        <a href="<?= site_url('ignitegen/tables') ?>" class="btn btn-outline-secondary">Cancel</a>
    </div>

</form>

<?= $this->endSection() ?>
