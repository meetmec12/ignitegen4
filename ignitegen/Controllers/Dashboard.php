<?php

namespace IgniteGen\Controllers;

use CodeIgniter\Controller;
use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * IgniteGen Dashboard
 *
 * Landing page for the IgniteGen web UI.
 * Shows connected database, available tables, and generation status.
 */
class Dashboard extends Controller
{
    protected IgniteGenConfig $igConfig;

    public function __construct()
    {
        $this->igConfig = config('IgniteGen');
    }

    public function index(): string
    {
        $data = [
            'title'   => 'IgniteGen Dashboard',
            'config'  => $this->igConfig,
            'version' => '1.0.0',
        ];

        return view('IgniteGen\Views\pages\dashboard', $data);
    }
}
