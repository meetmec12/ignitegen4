<?php

namespace IgniteGen\Controllers;

use CodeIgniter\Controller;

/**
 * Project Controller
 *
 * Manages the database connection configuration.
 * Writes CI4 database settings to the .env file and
 * provides a live connection test endpoint.
 */
class Project extends Controller
{
    // BEGIN CUSTOM:project_properties
    // END CUSTOM:project_properties

    /**
     * Strip CR/LF and other control characters so a value can never
     * inject additional .env lines, then trim surrounding whitespace.
     */
    private function sanitizeValue(?string $value): string
    {
        $value = (string) ($value ?? '');

        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '';

        return trim($value);
    }

    private function validationRules(): array
    {
        return [
            'host'     => ['label' => 'Host', 'rules' => 'required|string|max_length[255]'],
            'database' => ['label' => 'Database', 'rules' => 'required|string|max_length[64]'],
            'username' => ['label' => 'Username', 'rules' => 'required|string|max_length[96]'],
            'port'     => ['label' => 'Port', 'rules' => 'required|integer|greater_than[0]|less_than[65536]'],
        ];
    }

    public function index(): string
    {
        return view('IgniteGen\Views\pages\project', [
            'title' => 'Database Connection',
        ]);
    }

    public function save(): \CodeIgniter\HTTP\RedirectResponse
    {
        $host     = $this->sanitizeValue($this->request->getPost('host'));
        $database = $this->sanitizeValue($this->request->getPost('database'));
        $username = $this->sanitizeValue($this->request->getPost('username'));
        $password = $this->sanitizeValue($this->request->getPost('password'));
        $port     = $this->sanitizeValue($this->request->getPost('port'));

        if (! $this->validate($this->validationRules())) {
            return redirect()
                ->to(site_url('ignitegen/project'))
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $envPath = ROOTPATH . '.env';

        $lines = file_exists($envPath)
            ? file($envPath, FILE_IGNORE_NEW_LINES)
            : [];

        $settings = [
            'database.default.hostname' => $host,
            'database.default.database' => $database,
            'database.default.username' => $username,
            'database.default.password' => $password,
            'database.default.DBDriver' => 'MySQLi',
            'database.default.port'     => $port,
        ];

        // Replace, preserve, or append each setting. DBPrefix is kept as-is
        // when it is already present because the form does not manage it.
        foreach ($settings as $key => $value) {
            $found = false;

            foreach ($lines as $i => $line) {
                if (str_starts_with(ltrim($line), $key . '=') ||
                    str_starts_with(ltrim($line), '# ' . $key . '=')) {
                    $lines[$i] = $key . '=' . $value;
                    $found     = true;
                    break;
                }
            }

            if (! $found) {
                $lines[] = $key . '=' . $value;
            }
        }

        // Atomic write: temp file in the same directory, then rename.
        $tempPath = $envPath . '.tmp';

        if (@file_put_contents($tempPath, implode(PHP_EOL, $lines) . PHP_EOL) === false) {
            return redirect()
                ->to(site_url('ignitegen/project'))
                ->with('error', 'Could not write the environment file.');
        }

        if (! @rename($tempPath, $envPath)) {
            @unlink($tempPath);

            return redirect()
                ->to(site_url('ignitegen/project'))
                ->with('error', 'Could not update the environment file.');
        }

        // BEGIN CUSTOM:project_save_after
        // END CUSTOM:project_save_after

        return redirect()
            ->to(site_url('ignitegen/project'))
            ->with('success', 'Database configuration saved.');
    }

    public function testConnection(): \CodeIgniter\HTTP\ResponseInterface
    {
        $host     = $this->sanitizeValue($this->request->getPost('host'));
        $database = $this->sanitizeValue($this->request->getPost('database'));
        $username = $this->sanitizeValue($this->request->getPost('username'));
        $password = (string) ($this->request->getPost('password') ?? '');
        $password = trim(preg_replace('/[\r\n\x00-\x1F\x7F]/u', '', $password) ?? '');
        $port     = $this->sanitizeValue($this->request->getPost('port'));

        $validated = $this->validate($this->validationRules());

        if (! $validated) {
            return $this->response
                ->setStatusCode(422)
                ->setContentType('application/json')
                ->setJSON([
                    'success' => false,
                    'message' => implode(' ', $this->validator->getErrors()),
                ]);
        }

        // BEGIN CUSTOM:project_test_before
        // END CUSTOM:project_test_before

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $host,
                (int) $port,
                $database
            );

            $pdo = new \PDO($dsn, $username, $password, [
                \PDO::ATTR_TIMEOUT => 5,
            ]);
            $pdo = null;

            return $this->response
                ->setContentType('application/json')
                ->setJSON(['success' => true, 'message' => 'Connection successful.']);
        } catch (\PDOException $e) {
            return $this->response
                ->setContentType('application/json')
                ->setJSON(['success' => false, 'message' => 'Connection failed: ' . $e->getMessage()]);
        }
    }
}
