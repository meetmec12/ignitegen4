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

    private const ALLOWED_PAGES = ['list', 'add', 'edit', 'view'];

    private const ALLOWED_INPUT_TYPES = ['text', 'number', 'email', 'textarea', 'select', 'date', 'file'];

    /**
     * Strip CR/LF and other control characters, then trim.
     */
    private function sanitizeValue(?string $value): string
    {
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', (string) ($value ?? '')) ?? '';

        return trim($value);
    }

    /**
     * Normalize a field label for storage and generated-code emission.
     *
     * Labels are written into generated PHP and view markup, so anything
     * that could carry markup or code — angle brackets, control characters
     * and characters outside a plain-text repertoire — is stripped before
     * the value reaches the config store.
     */
    private function sanitizeLabel(?string $value): string
    {
        $value = $this->sanitizeValue($value);

        return preg_replace(
            "/[^\p{L}\p{N} _.,:;!?()'\-&%\/]/u",
            '',
            $value
        ) ?? '';
    }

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

        return view('IgniteGen\Views\pages\tables', [
            'title'  => 'Tables',
            'tables' => $tables,
        ]);
    }

    public function configure(string $table): string
    {
        $config = ConfigStore::get('tables.' . $table, []);

        // BEGIN CUSTOM:tables_configure_before
        // END CUSTOM:tables_configure_before

        return view('IgniteGen\Views\pages\tables_configure', [
            'title'  => 'Configure — ' . $table,
            'table'  => $table,
            'config' => $config,
        ]);
    }

    public function save(string $table): \CodeIgniter\HTTP\RedirectResponse
    {
        $table = $this->sanitizeValue($table);

        if ($table === '' || preg_match('/^[A-Za-z0-9_]+$/', $table) !== 1) {
            return redirect()
                ->to('/ignitegen/tables')
                ->with('error', 'Invalid table name.');
        }

        $postedPages = $this->request->getPost('pages');
        $postedPages = is_array($postedPages) ? $postedPages : [];

        $postedFields = $this->request->getPost('fields');
        $postedFields = is_array($postedFields) ? $postedFields : [];

        $pages = [];

        foreach ($postedPages as $page) {
            $page = $this->sanitizeValue((string) $page);

            if (! in_array($page, self::ALLOWED_PAGES, true)) {
                return redirect()
                    ->to('/ignitegen/tables/' . $table)
                    ->withInput()
                    ->with('error', 'Invalid page type "' . $page . '".');
            }

            if (! in_array($page, $pages, true)) {
                $pages[] = $page;
            }
        }

        $fields = [];

        foreach ($postedFields as $fieldName => $fieldConfig) {
            $fieldName = $this->sanitizeValue((string) $fieldName);

            if ($fieldName === '' || preg_match('/^[A-Za-z0-9_]+$/', $fieldName) !== 1) {
                return redirect()
                    ->to('/ignitegen/tables/' . $table)
                    ->withInput()
                    ->with('error', 'Invalid field name.');
            }

            if (! is_array($fieldConfig)) {
                return redirect()
                    ->to('/ignitegen/tables/' . $table)
                    ->withInput()
                    ->with('error', 'Malformed field configuration.');
            }

            $inputType = $this->sanitizeValue((string) ($fieldConfig['input_type'] ?? ''));

            if (! in_array($inputType, self::ALLOWED_INPUT_TYPES, true)) {
                return redirect()
                    ->to('/ignitegen/tables/' . $table)
                    ->withInput()
                    ->with('error', 'Invalid input type for field "' . $fieldName . '".');
            }

            $fields[$fieldName] = [
                'name'       => $fieldName,
                'label'      => $this->sanitizeLabel((string) ($fieldConfig['label'] ?? '')),
                'input_type' => $inputType,
                'required'   => array_key_exists('required', $fieldConfig),
                'searchable' => array_key_exists('searchable', $fieldConfig),
            ];
        }

        $config = [
            'pages'         => $pages,
            'fields'        => $fields,
            'requireLogin'  => (bool) $this->request->getPost('requireLogin'),
        ];

        ConfigStore::set('tables.' . $table, $config);

        // BEGIN CUSTOM:tables_save_after
        // END CUSTOM:tables_save_after

        return redirect()
            ->to('/ignitegen/tables')
            ->with('success', 'Configuration for "' . $table . '" saved.');
    }
}
