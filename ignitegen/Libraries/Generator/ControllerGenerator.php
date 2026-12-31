<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * ControllerGenerator
 *
 * Generates a ResourceController covering List, Add, Edit, View and Delete
 * for a given database table.
 */
class ControllerGenerator
{
    protected IgniteGenConfig $config;
    protected string $outputPath;

    public function __construct(IgniteGenConfig $config, string $outputPath)
    {
        $this->config     = $config;
        $this->outputPath = $outputPath;
    }

    /**
     * @param  string $table
     * @param  array  $schema
     * @param  array  $options  Keys: pages (array of 'list','add','edit','view','delete')
     * @return string[]
     */
    public function generate(string $table, array $schema, array $options = []): array
    {
        $studly     = $this->toStudlyCase($table);
        $className  = $studly . 'Controller';
        $modelClass = $studly . 'Model';
        $viewPrefix = strtolower($table);

        $content  = $this->buildContent($className, $modelClass, $viewPrefix, $table);
        $filePath = $this->outputPath . '/app/Controllers/' . $className . '.php';

        $generator = new CodeGenerator();
        $generator->writeWithCustomBlocks($filePath, $content);

        return [$filePath];
    }

    // ----------------------------------------------------------------

    private function buildContent(
        string $className,
        string $modelClass,
        string $viewPrefix,
        string $table
    ): string {
        $start = $this->config->customCodeStart;
        $end   = $this->config->customCodeEnd;

        return <<<PHP
<?php

namespace App\Controllers;

use App\Models\\{$modelClass};
use CodeIgniter\Controller;

class {$className} extends Controller
{
    protected {$modelClass} \$model;

    public function __construct()
    {
        \$this->model = new {$modelClass}();
    }

    // ----------------------------------------------------------------
    // List
    // ----------------------------------------------------------------

    public function index(): string
    {
        {$start}:before_list
        {$end}

        \$data['rows'] = \$this->model->paginate(25);
        \$data['pager'] = \$this->model->pager;

        {$start}:after_list
        {$end}

        return view('{$viewPrefix}/list', \$data);
    }

    // ----------------------------------------------------------------
    // Add
    // ----------------------------------------------------------------

    public function add(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        {$start}:before_add
        {$end}

        if (\$this->request->getMethod() === 'post') {
            \$post = \$this->request->getPost();

            if (\$this->model->insert(\$post)) {
                {$start}:after_add_success
                {$end}
                return redirect()->to('{$viewPrefix}')->with('success', 'Record added.');
            }
        }

        \$data['validation'] = \$this->model->errors();

        {$start}:after_add
        {$end}

        return view('{$viewPrefix}/add', \$data);
    }

    // ----------------------------------------------------------------
    // Edit
    // ----------------------------------------------------------------

    public function edit(int \$id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        \$data['row'] = \$this->model->find(\$id);

        if (! \$data['row']) {
            return redirect()->to('{$viewPrefix}')->with('error', 'Record not found.');
        }

        {$start}:before_edit
        {$end}

        if (\$this->request->getMethod() === 'post') {
            \$post = \$this->request->getPost();

            if (\$this->model->update(\$id, \$post)) {
                {$start}:after_edit_success
                {$end}
                return redirect()->to('{$viewPrefix}')->with('success', 'Record updated.');
            }
        }

        \$data['validation'] = \$this->model->errors();

        {$start}:after_edit
        {$end}

        return view('{$viewPrefix}/edit', \$data);
    }

    // ----------------------------------------------------------------
    // View
    // ----------------------------------------------------------------

    public function view(int \$id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        \$data['row'] = \$this->model->find(\$id);

        if (! \$data['row']) {
            return redirect()->to('{$viewPrefix}')->with('error', 'Record not found.');
        }

        {$start}:before_view
        {$end}

        return view('{$viewPrefix}/view', \$data);
    }

    // ----------------------------------------------------------------
    // Delete
    // ----------------------------------------------------------------

    public function delete(int \$id): \CodeIgniter\HTTP\RedirectResponse
    {
        {$start}:before_delete
        {$end}

        \$this->model->delete(\$id);

        {$start}:after_delete
        {$end}

        return redirect()->to('{$viewPrefix}')->with('success', 'Record deleted.');
    }

    {$start}:custom_methods
    // Add your custom controller methods here.
    // This block is preserved on every regeneration.
    {$end}
}
PHP;
    }

    private function toStudlyCase(string $value): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value)));
    }
}
