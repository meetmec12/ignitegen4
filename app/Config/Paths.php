<?php

namespace Config;

/*
 * IgniteGen 4 — Path Configuration
 * Tells CodeIgniter where to find the system and application directories.
 */

class Paths
{
    /**
     * Path to the CodeIgniter system directory.
     * The framework is installed via Composer under vendor/.
     */
    public string $systemDirectory = __DIR__ . '/../../vendor/codeigniter4/framework/system';

    /**
     * Path to the application directory.
     */
    public string $appDirectory = __DIR__ . '/..';

    /**
     * Path to the writable directory for caches, logs, and sessions.
     */
    public string $writableDirectory = __DIR__ . '/../../writable';

    /**
     * Path to the tests directory.
     */
    public string $testsDirectory = __DIR__ . '/../../tests';

    /**
     * Path to the application view directory.
     */
    public string $viewDirectory = __DIR__ . '/../Views';

    /**
     * Directory holding the .env file (project root).
     */
    public string $envDirectory = __DIR__ . '/../../';
}
