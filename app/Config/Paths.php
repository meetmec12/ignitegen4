<?php

/*
 * IgniteGen 4 — Path Configuration
 * Tells CodeIgniter where to find the system and application directories.
 */

class Paths
{
    /**
     * Path to the CodeIgniter system directory.
     * When installed via Composer this resolves automatically.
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
}
