<?php

/*
 * IgniteGen 4 — Public Entry Point
 * All web requests route through this file.
 */

// Reject direct file access outside a web server context.
if (! isset($_SERVER['DOCUMENT_ROOT'])) {
    die('Direct script access is not allowed.');
}

// Point to the framework root (one level up from public/).
$pathsConfig = FCPATH . '../app/Config/Paths.php';

// CodeIgniter bootstrap
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
require_once realpath(FCPATH . '../vendor/codeigniter4/framework/system/bootstrap.php');
