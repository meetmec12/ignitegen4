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

    private function readPages(): array
    {
        if (! file_exists($this->pagesFile)) {
            return [];
        }

        $json = file_get_contents($this->pagesFile);

        if ($json === false || $json === '') {
            return [];
        }

        $data = json_decode($json, true);

        return is_array($data) ? $data : [];
    }

    private function writePages(array $pages): void
    {
        $dir = dirname($this->pagesFile);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(
            $this->pagesFile,
            json_encode(array_values($pages), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    // ----------------------------------------------------------------
    // Actions
    // ----------------------------------------------------------------

    public function index(): string
    {
        return view('ignitegen/Views/pages/pages', [
            'title' => 'Custom Pages',
            'pages' => $this->readPages(),
        ]);
    }

    public function create(): string
    {
        return view('ignitegen/Views/pages/pages_form', [
            'title'  => 'New Custom Page',
            'action' => 'create',
            'page'   => [],
        ]);
    }

    public function store(): \CodeIgniter\HTTP\RedirectResponse
    {
        $pages = $this->readPages();

        $pages[] = [
            'name'             => $this->request->getPost('name')             ?? '',
            'route'            => $this->request->getPost('route')            ?? '',
            'controller_class' => $this->request->getPost('controller_class') ?? '',
            'description'      => $this->request->getPost('description')      ?? '',
        ];

        $this->writePages($pages);

        // BEGIN CUSTOM:pages_store_after
        // END CUSTOM:pages_store_after

        return redirect()
            ->to('/ignitegen/pages')
            ->with('success', 'Custom page created.');
    }

    public function edit(int $id): string
    {
        $pages = $this->readPages();
        $page  = $pages[$id] ?? [];

        return view('ignitegen/Views/pages/pages_form', [
            'title'  => 'Edit Custom Page',
            'action' => 'edit',
            'id'     => $id,
            'page'   => $page,
        ]);
    }

    public function update(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $pages = $this->readPages();

        if (isset($pages[$id])) {
            $pages[$id] = [
                'name'             => $this->request->getPost('name')             ?? '',
                'route'            => $this->request->getPost('route')            ?? '',
                'controller_class' => $this->request->getPost('controller_class') ?? '',
                'description'      => $this->request->getPost('description')      ?? '',
            ];
        }

        $this->writePages($pages);

        // BEGIN CUSTOM:pages_update_after
        // END CUSTOM:pages_update_after

        return redirect()
            ->to('/ignitegen/pages')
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
            ->to('/ignitegen/pages')
            ->with('success', 'Custom page deleted.');
    }
}
