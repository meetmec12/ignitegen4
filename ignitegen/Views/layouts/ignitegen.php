<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'IgniteGen UI') ?> — IgniteGen 4</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/ignitegen.css') ?>">
</head>
<body class="ig-ui">

<div class="d-flex" id="ig-wrapper">

    <!-- Sidebar -->
    <nav id="ig-sidebar" class="d-flex flex-column p-3 text-white bg-dark" style="min-height:100vh;width:240px;">
        <a href="<?= site_url('ignitegen') ?>" class="d-flex align-items-center mb-4 text-white text-decoration-none">
            <span class="fs-5 fw-bold">⚡ IgniteGen</span>
        </a>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="<?= site_url('ignitegen/dashboard') ?>" class="nav-link text-white <?= in_array(uri_string(), ['ignitegen', 'ignitegen/dashboard'], true) ? 'active' : '' ?>">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="<?= site_url('ignitegen/project') ?>" class="nav-link text-white <?= str_starts_with(uri_string(), 'ignitegen/project') ? 'active' : '' ?>">
                    Project / DB
                </a>
            </li>
            <li>
                <a href="<?= site_url('ignitegen/tables') ?>" class="nav-link text-white <?= str_starts_with(uri_string(), 'ignitegen/tables') ? 'active' : '' ?>">
                    Tables
                </a>
            </li>
            <li>
                <a href="<?= site_url('ignitegen/generate') ?>" class="nav-link text-white <?= str_starts_with(uri_string(), 'ignitegen/generate') ? 'active' : '' ?>">
                    Generate
                </a>
            </li>
            <li>
                <a href="<?= site_url('ignitegen/theme') ?>" class="nav-link text-white <?= str_starts_with(uri_string(), 'ignitegen/theme') ? 'active' : '' ?>">
                    Theme
                </a>
            </li>
            <li>
                <a href="<?= site_url('ignitegen/pages') ?>" class="nav-link text-white <?= str_starts_with(uri_string(), 'ignitegen/pages') ? 'active' : '' ?>">
                    Custom Pages
                </a>
            </li>
        </ul>
        <div class="mt-auto">
            <small class="text-secondary d-block mb-2">IgniteGen v1.0.0</small>
            <a href="<?= site_url('ignitegen/logout') ?>" class="nav-link text-white p-0">Sign out</a>
        </div>
    </nav>

    <!-- Main content -->
    <main class="flex-grow-1 p-4">

        <?php if (session()->has('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= esc(session('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->has('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= esc(session('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <h1 class="h4 mb-4"><?= esc($title ?? '') ?></h1>

        <?= $this->renderSection('content') ?>

    </main>
</div>

<script src="<?= base_url('assets/js/ignitegen.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
