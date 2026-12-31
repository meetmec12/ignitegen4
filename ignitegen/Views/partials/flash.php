<?php
/**
 * Flash message partial.
 *
 * Include this at the top of a view's content block to display
 * session flash messages for 'success', 'error', and 'info' keys.
 */

$flashMap = [
    'success' => 'alert-success',
    'error'   => 'alert-danger',
    'info'    => 'alert-info',
];
?>

<?php foreach ($flashMap as $key => $cssClass): ?>
    <?php if (session()->getFlashdata($key) !== null): ?>
        <div class="alert <?= $cssClass ?> alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata($key)) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
