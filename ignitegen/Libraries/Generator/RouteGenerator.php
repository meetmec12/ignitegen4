<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * RouteGenerator
 *
 * Rewrites the generated routes file (app/Config/Routes-Generated.php by
 * default) from the set of tables marked as generated.
 *
 * The file is rebuilt wholesale on every generation run. A single custom
 * block, custom_routes, survives regeneration so hand-written routes are
 * never lost. Removing a table from the generation set removes its route
 * group on the next run.
 */
class RouteGenerator
{
    protected IgniteGenConfig $config;
    protected string $appPath;

    public function __construct(IgniteGenConfig $config, string $appPath)
    {
        $this->config  = $config;
        $this->appPath = $appPath;
    }

    /**
     * @param  array<string>                        $tables       Tables marked as generated
     * @param  array<string, array<string, mixed>>  $tableConfigs Per-table config: pages, requireLogin
     * @return string Absolute path of the written file
     */
    public function generate(array $tables, array $tableConfigs): string
    {
        $content  = $this->buildContent($tables, $tableConfigs);
        $filePath = $this->appPath . '/' . $this->config->generatedRoutesFile;

        (new CodeGenerator())->writeWithCustomBlocks($filePath, $content);

        return $filePath;
    }

    // ----------------------------------------------------------------

    /**
     * @param  array<string>                        $tables
     * @param  array<string, array<string, mixed>>  $tableConfigs
     */
    private function buildContent(array $tables, array $tableConfigs): string
    {
        $blocks = '';

        foreach (array_values($tables) as $table) {
            $table = (string) $table;

            if ($table === '') {
                continue;
            }

            $spec   = isset($tableConfigs[$table]) && is_array($tableConfigs[$table])
                ? $tableConfigs[$table]
                : [];
            $blocks .= "\n" . $this->buildTableRoutes($table, $spec);
        }

        $start = $this->config->customCodeStart;
        $end   = $this->config->customCodeEnd;

        return <<<PHP
<?php

/**
 * Generated application routes.
 *
 * This file is rewritten by IgniteGen on every generation run and is loaded
 * from app/Config/Routes.php. It contains one route group per table that was
 * part of the most recent run; tables that are no longer selected have their
 * group removed. Hand-written routes survive regeneration when they are
 * placed inside the custom_routes block at the bottom of this file.
 */

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection \$routes */
{$blocks}
{$start}:custom_routes
// Add manual routes here. Everything inside this block is preserved.
{$end}
PHP;
    }

    /**
     * @param  array<string, mixed> $spec  pages (list of list/add/edit/view), requireLogin (bool)
     */
    private function buildTableRoutes(string $table, array $spec): string
    {
        $pages = array_values(array_intersect(
            ['list', 'add', 'edit', 'view'],
            array_map('strval', (array) ($spec['pages'] ?? ['list', 'add', 'edit', 'view']))
        ));

        if ($pages === []) {
            $pages = ['list', 'add', 'edit', 'view'];
        }

        $base        = strtolower($table);
        $controller  = '\\App\\Controllers\\' . $this->toStudlyCase($table) . 'Controller';
        $listPage    = in_array('list', $pages, true);
        $addPage     = in_array('add', $pages, true);
        $editPage    = in_array('edit', $pages, true);
        $viewPage    = in_array('view', $pages, true);
        $deleteRoute = $addPage || $editPage;

        $requireLogin = ! array_key_exists('requireLogin', $spec) || (bool) $spec['requireLogin'];
        $groupOptions = $requireLogin ? "['filter' => '{$this->config->authFilterAlias}'], " : '';

        $lines = '';

        if ($listPage) {
            $lines .= "    \$routes->get('/', '{$controller}::index');\n";
        }

        if ($addPage) {
            $lines .= "    \$routes->get('add', '{$controller}::add');\n";
            $lines .= "    \$routes->post('add', '{$controller}::add');\n";
        }

        if ($editPage) {
            $lines .= "    \$routes->get('edit/(:num)', '{$controller}::edit/$1');\n";
            $lines .= "    \$routes->post('edit/(:num)', '{$controller}::edit/$1');\n";
        }

        if ($viewPage) {
            $lines .= "    \$routes->get('view/(:num)', '{$controller}::view/$1');\n";
        }

        if ($deleteRoute) {
            $lines .= "    \$routes->get('delete/(:num)', '{$controller}::delete/$1');\n";
            $lines .= "    \$routes->post('delete/(:num)', '{$controller}::delete/$1');\n";
        }

        return <<<PHP
// Generated routes for the "{$table}" table.
\$routes->group('{$base}', {$groupOptions}static function (\$routes) {
{$lines}});
PHP;
    }

    private function toStudlyCase(string $value): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value)));
    }
}
