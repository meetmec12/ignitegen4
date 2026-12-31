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

    public function index(): string
    {
        return view('ignitegen/Views/pages/project', [
            'title' => 'Database Connection',
        ]);
    }

    public function save(): \CodeIgniter\HTTP\RedirectResponse
    {
        $host     = $this->request->getPost('host')     ?? 'localhost';
        $database = $this->request->getPost('database') ?? '';
        $username = $this->request->getPost('username') ?? '';
        $password = $this->request->getPost('password') ?? '';
        $port     = $this->request->getPost('port')     ?? '3306';

        $envPath = ROOTPATH . '.env';

        $lines = file_exists($envPath)
            ? file($envPath, FILE_IGNORE_NEW_LINES)
            : [];

        $settings = [
            'db.default.hostname' => $host,
            'db.default.database' => $database,
            'db.default.username' => $username,
            'db.default.password' => $password,
            'db.default.port'     => $port,
        ];

        // Replace or append each setting.
        foreach ($settings as $key => $value) {
            $found = false;
            foreach ($lines as $i => $line) {
                if (str_starts_with(ltrim($line), $key . '=') ||
                    str_starts_with(ltrim($line), '# ' . $key . '=')) {
                    $lines[$i] = $key . '=' . $value;
                    $found = true;
                    break;
                }
            }
            if (! $found) {
                $lines[] = $key . '=' . $value;
            }
        }

        file_put_contents($envPath, implode(PHP_EOL, $lines) . PHP_EOL);

        // BEGIN CUSTOM:project_save_after
        // END CUSTOM:project_save_after

        return redirect()
            ->to('/ignitegen/project')
            ->with('success', 'Database configuration saved.');
    }

    public function testConnection(): \CodeIgniter\HTTP\ResponseInterface
    {
        $host     = $this->request->getPost('host')     ?? 'localhost';
        $database = $this->request->getPost('database') ?? '';
        $username = $this->request->getPost('username') ?? '';
        $password = $this->request->getPost('password') ?? '';
        $port     = (int) ($this->request->getPost('port') ?? 3306);

        // BEGIN CUSTOM:project_test_before
        // END CUSTOM:project_test_before

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $host,
                $port,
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
                ->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
