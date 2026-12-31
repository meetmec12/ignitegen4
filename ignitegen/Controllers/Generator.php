<?php

namespace IgniteGen\Controllers;

use CodeIgniter\Controller;
use IgniteGen\Libraries\Generator\CodeGenerator;
use IgniteGen\Libraries\Schema\SchemaReader;

/**
 * Generator Controller
 *
 * Handles the code generation workflow:
 * 1. User selects tables and options in the web UI.
 * 2. SchemaReader reads the live database schema.
 * 3. CodeGenerator writes the files, preserving custom blocks.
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
        $db      = \Config\Database::connect();
        $reader  = new SchemaReader($db);
        $gen     = new CodeGenerator();

        $tables  = $this->request->getPost('tables') ?? [];
        $options = [
            'pages' => $this->request->getPost('pages') ?? ['list', 'add', 'edit', 'view'],
            'theme' => $this->request->getPost('theme') ?? 'default',
        ];

        $written = [];

        foreach ($tables as $table) {
            $schema  = $reader->getColumns($table);
            $files   = $gen->generate($table, $schema, $options);
            $written = array_merge($written, $files);
        }

        return redirect()
            ->to('/ignitegen/generate')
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
