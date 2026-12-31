<?php

namespace IgniteGen\Controllers;

use CodeIgniter\Controller;

/**
 * Pages Controller
 *
 * Manages custom (non-database) pages stored in writable/ignitegen_pages.json.
 */
class Pages extends Controller
{
    private string $pagesFile;

    public function __construct()
    {
        $this->pagesFile = WRITEPATH . 'ignitegen_pages.json';
    }

    // BEGIN CUSTOM:pages_properties
    // END CUSTOM:pages_properties

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    /**
     * Strip CR/LF and other control characters, then trim.
     */
    private function sanitizeValue(?string $value): string
    {
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', (string) ($value ?? '')) ?? '';

        return trim($value);
    }

    private function validationRules(): array
    {
        return [
            'name'             => ['label' => 'Page Name', 'rules' => 'required|string|max_length[128]'],
            'route'            => ['label' => 'Route', 'rules' => 'required|regex_match[/^[A-Za-z0-9\/\-_]+$/]|max_length[255]'],
            'controller_class' => ['label' => 'Controller Class Name', 'rules' => 'required|regex_match[/^[A-Za-z_][A-Za-z0-9_]*$/]|max_length[128]'],
            'description'      => ['label' => 'Description', 'rules' => 'permit_empty|string|max_length[1024]'],
        ];
    }

    /**
     * Malformed or unreadable JSON is treated as an empty page list.
     */
    private function readPages(): array
    {
        if (! file_exists($this->pagesFile)) {
            return [];
        }

        $json = @file_get_contents($this->pagesFile);

        if ($json === false || $json === '') {
            return [];
        }

        $data = json_decode($json, true);

        return is_array($data) ? $data : [];
    }

    /**
     * Persist pages atomically: temp file in the same directory, then rename.
     */
    private function writePages(array $pages): void
    {
        $dir = dirname($this->pagesFile);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $json = json_encode(array_values($pages), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            return;
        }

        $tempPath = $this->pagesFile . '.' . getmypid() . '.tmp';

        if (@file_put_contents($tempPath, $json) === false) {
            return;
        }

        if (! @rename($tempPath, $this->pagesFile)) {
            @unlink($tempPath);
        }
    }

    /**
     * Build the persisted page record from validated POST input.
     */
    private function pageFromPost(): array
    {
        return [
            'name'             => $this->sanitizeValue($this->request->getPost('name')),
            'route'            => $this->sanitizeValue($this->request->getPost('route')),
            'controller_class' => $this->sanitizeValue($this->request->getPost('controller_class')),
            'description'      => $this->sanitizeValue($this->request->getPost('description')),
        ];
    }

    // ----------------------------------------------------------------
    // Actions
    // ----------------------------------------------------------------

    public function index(): string
    {
        return view('IgniteGen\Views\pages\pages', [
            'title' => 'Custom Pages',
            'pages' => $this->readPages(),
        ]);
    }

    public function create(): string
    {
        return view('IgniteGen\Views\pages\pages_form', [
            'title'  => 'New Custom Page',
            'action' => 'create',
            'page'   => [],
        ]);
    }

    public function store(): \CodeIgniter\HTTP\RedirectResponse
    {
        if (! $this->validate($this->validationRules())) {
            return redirect()
                ->to(site_url('ignitegen/pages/create'))
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $pages = $this->readPages();

        $pages[] = $this->pageFromPost();

        $this->writePages($pages);

        // BEGIN CUSTOM:pages_store_after
        // END CUSTOM:pages_store_after

        return redirect()
            ->to(site_url('ignitegen/pages'))
            ->with('success', 'Custom page created.');
    }

    public function edit(int $id): string
    {
        $pages = $this->readPages();
        $page  = $pages[$id] ?? [];

        return view('IgniteGen\Views\pages\pages_form', [
            'title'  => 'Edit Custom Page',
            'action' => 'edit',
            'id'     => $id,
            'page'   => $page,
        ]);
    }

    public function update(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        if (! $this->validate($this->validationRules())) {
            return redirect()
                ->to(site_url('ignitegen/pages/edit/' . $id))
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $pages = $this->readPages();

        if (isset($pages[$id])) {
            $pages[$id] = $this->pageFromPost();
        }

        $this->writePages($pages);

        // BEGIN CUSTOM:pages_update_after
        // END CUSTOM:pages_update_after

        return redirect()
            ->to(site_url('ignitegen/pages'))
            ->with('success', 'Custom page updated.');
    }

    public function delete(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $pages = $this->readPages();

        if (isset($pages[$id])) {
            array_splice($pages, $id, 1);
        }

        $this->writePages($pages);

        // BEGIN CUSTOM:pages_delete_after
        // END CUSTOM:pages_delete_after

        return redirect()
            ->to(site_url('ignitegen/pages'))
            ->with('success', 'Custom page deleted.');
    }
}
