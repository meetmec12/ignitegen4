<?php

namespace IgniteGen\Controllers;

use CodeIgniter\Controller;
use IgniteGen\Libraries\ConfigStore;
use IgniteGen\Libraries\Generator\CodeGenerator;
use IgniteGen\Libraries\Schema\SchemaReader;

/**
 * Generator Controller
 *
 * Handles the code generation workflow:
 * 1. User selects tables and options in the web UI.
 * 2. SchemaReader reads the live database schema.
 * 3. Per-table configuration (pages, field labels and input types,
 *    login requirement, theme) is loaded from ConfigStore.
 * 4. CodeGenerator writes the files into the application directory,
 *    preserving custom blocks and rewriting generated routes.
 */
class Generator extends Controller
{
    public function index(): string
    {
        $db     = \Config\Database::connect();
        $reader = new SchemaReader($db);

        $data = [
            'title'  => 'Generate Code',
            'tables' => $reader->getTables(),
        ];

        return view('IgniteGen\Views\pages\generate', $data);
    }

    public function run(): \CodeIgniter\HTTP\RedirectResponse
    {
        $db     = \Config\Database::connect();
        $reader = new SchemaReader($db);
        $gen    = new CodeGenerator();
        $config = config('IgniteGen');

        $postedTables = $this->request->getPost('tables') ?? [];
        $postedTables = is_array($postedTables) ? $postedTables : [];

        $postedPages = $this->request->getPost('pages') ?? ['list', 'add', 'edit', 'view'];
        $postedPages = array_values(array_intersect(
            ['list', 'add', 'edit', 'view'],
            array_map('strval', is_array($postedPages) ? $postedPages : [])
        ));

        if ($postedTables === []) {
            return redirect()
                ->to(site_url('ignitegen/generate'))
                ->with('error', 'Select at least one table to generate.');
        }

        $tables = [];

        foreach ($postedTables as $table) {
            $table = trim((string) $table);

            if ($table === '' || preg_match('/^[A-Za-z0-9_]+$/', $table) !== 1) {
                return redirect()
                    ->to(site_url('ignitegen/generate'))
                    ->with('error', 'Invalid table name "' . $table . '".');
            }

            if (! in_array($table, $tables, true)) {
                $tables[] = $table;
            }
        }

        $theme     = (string) ConfigStore::get('theme', $config->defaultTheme);
        $written   = [];
        $routeSpec = [];

        foreach ($tables as $table) {
            $schema = $reader->getColumns($table);
            $stored = ConfigStore::get('tables.' . $table, []);
            $stored = is_array($stored) ? $stored : [];

            $pages = array_values(array_intersect(
                ['list', 'add', 'edit', 'view'],
                array_map('strval', (array) ($stored['pages'] ?? $postedPages))
            ));

            if ($pages === []) {
                $pages = $postedPages;
            }

            $fields = isset($stored['fields']) && is_array($stored['fields']) ? $stored['fields'] : [];

            $mail = isset($stored['mail']) && is_array($stored['mail']) ? $stored['mail'] : [];

            $requireLogin = array_key_exists('requireLogin', $stored)
                ? (bool) $stored['requireLogin']
                : true;

            $options = [
                'pages'         => $pages,
                'fields'        => $fields,
                'theme'        => $theme,
                'require_login' => $requireLogin,
                'mail'         => $mail,
            ];

            $files   = $gen->generate($table, $schema, $options);
            $written = array_merge($written, $files);

            $routeSpec[$table] = [
                'pages'        => $pages,
                'requireLogin' => $requireLogin,
            ];
        }

        // The generated routes file is rebuilt from exactly the tables of this
        // run: unselected tables lose their route group on the next run.
        ConfigStore::set('generated', $tables);

        $written[] = $gen->generateRoutes($tables, $routeSpec);

        return redirect()
            ->to(site_url('ignitegen/generate'))
            ->with('success', count($written) . ' file(s) generated.')
            ->with('files', $written);
    }

    public function preview(): string
    {
        $db     = \Config\Database::connect();
        $reader = new SchemaReader($db);
        $table  = $this->request->getGet('table') ?? '';

        $data = [
            'title'  => 'Preview — ' . $table,
            'table'  => $table,
            'schema' => $table ? $reader->getColumns($table) : [],
        ];

        return view('IgniteGen\Views\pages\preview', $data);
    }
}
