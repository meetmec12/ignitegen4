<?php

namespace IgniteGen\Controllers;

use CodeIgniter\Controller;
use IgniteGen\Libraries\ConfigStore;

/**
 * Tables Controller
 *
 * Lists database tables and manages per-table code-generation configuration.
 */
class Tables extends Controller
{
    // BEGIN CUSTOM:tables_properties
    // END CUSTOM:tables_properties

    public function index(): string
    {
        $tables = [];

        try {
            $db     = \Config\Database::connect();
            $result = $db->query('SHOW TABLES');

            foreach ($result->getResultArray() as $row) {
                $tableName = array_values($row)[0];
                $countRow  = $db->query('SELECT COUNT(*) AS cnt FROM ' . $db->escapeIdentifiers($tableName))
                               ->getRowArray();

                $tables[] = [
                    'name'  => $tableName,
                    'count' => (int) ($countRow['cnt'] ?? 0),
                ];
            }
        } catch (\Throwable $e) {
            // No DB connection yet — pass empty list and let the view handle it.
        }

        return view('ignitegen/Views/pages/tables', [
            'title'  => 'Tables',
            'tables' => $tables,
        ]);
    }

    public function configure(string $table): string
    {
        $config = ConfigStore::get('tables.' . $table, []);

        // BEGIN CUSTOM:tables_configure_before
        // END CUSTOM:tables_configure_before

        return view('ignitegen/Views/pages/tables_configure', [
            'title'  => 'Configure — ' . $table,
            'table'  => $table,
            'config' => $config,
        ]);
    }

    public function save(string $table): \CodeIgniter\HTTP\RedirectResponse
    {
        $pages  = $this->request->getPost('pages')  ?? [];
        $fields = $this->request->getPost('fields') ?? [];

        $config = [
            'pages'  => $pages,
            'fields' => $fields,
        ];

        ConfigStore::set('tables.' . $table, $config);

        // BEGIN CUSTOM:tables_save_after
        // END CUSTOM:tables_save_after

        return redirect()
            ->to('/ignitegen/tables')
            ->with('success', 'Configuration for "' . $table . '" saved.');
    }
}
