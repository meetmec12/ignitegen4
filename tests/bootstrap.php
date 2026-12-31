<?php

declare(strict_types=1);

/**
 * Minimal PHPUnit bootstrap for the IgniteGen generator tests.
 *
 * The tests exercise generator classes that only depend on the project
 * autoloader, the path constants and the IgniteGen config class, so the
 * full CodeIgniter application is not booted here. Registrar discovery
 * and environment overrides in CodeIgniter\Config\BaseConfig are disabled
 * and the application Modules config is preloaded, which keeps config
 * construction lightweight.
 */

if (! defined('ROOTPATH')) {
    define('ROOTPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
}

if (! defined('APPPATH')) {
    define('APPPATH', ROOTPATH . 'app' . DIRECTORY_SEPARATOR);
}

if (! defined('WRITEPATH')) {
    define('WRITEPATH', ROOTPATH . 'writable' . DIRECTORY_SEPARATOR);
}

require ROOTPATH . 'vendor/autoload.php';
require APPPATH . 'Config/Modules.php';

CodeIgniter\Config\BaseConfig::$override = false;

if (! function_exists('config')) {
    function config(string $name): object
    {
        if ($name === 'IgniteGen' || $name === '\\IgniteGen\\Config\\IgniteGen') {
            return new IgniteGen\Config\IgniteGen();
        }

        throw new RuntimeException('Unsupported config requested by tests: ' . $name);
    }
}
