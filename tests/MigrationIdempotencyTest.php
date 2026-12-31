<?php

declare(strict_types=1);

namespace Tests;

use IgniteGen\Config\IgniteGen;
use IgniteGen\Libraries\Generator\MigrationGenerator;
use IgniteGen\Libraries\Generator\ModelGenerator;
use IgniteGen\Libraries\Generator\RouteGenerator;
use IgniteGen\Libraries\Generator\ViewGenerator;
use PHPUnit\Framework\TestCase;

/**
 * Covers the app-integration guarantees of the generator: one migration
 * file per table across repeated runs (with custom blocks preserved),
 * schema-faithful migration code, model timestamps that follow the real
 * columns, routes/views that agree on the selected page types, and
 * generated view/controller URLs routed through the CI4 URL helpers.
 */
final class MigrationIdempotencyTest extends TestCase
{
    private string $tmp;

    protected function setUp(): void
    {
        $this->tmp = rtrim(sys_get_temp_dir(), '/\\')
            . DIRECTORY_SEPARATOR . 'ignitegen-idem-' . getmypid();

        if (! is_dir($this->tmp)) {
            mkdir($this->tmp . '/Database/Migrations', 0755, true);
        }
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->tmp);
    }

    public function testRepeatedGenerationKeepsOneStableMigrationFile(): void
    {
        $generator = new MigrationGenerator(new IgniteGen(), $this->tmp);

        $first = $generator->generate('fixture_items', $this->schema());
        $path  = $first[0];

        // A user adds code inside the preserved custom block.
        $content = (string) file_get_contents($path);
        $content = str_replace(
            '// Add custom migration code here.',
            'echo "user code";',
            $content
        );
        file_put_contents($path, $content);

        $second = $generator->generate('fixture_items', $this->schema());

        $files = glob($this->tmp . '/Database/Migrations/*.php') ?: [];

        $this->assertSame([$path], $second);
        $this->assertCount(1, $files);
        $this->assertSame($path, $files[0]);

        $regenerated = (string) file_get_contents($path);
        $this->assertStringContainsString('class CreateFixtureItemsTable extends Migration', $regenerated);
        $this->assertStringContainsString('echo "user code";', $regenerated);
        $this->assertSame(1, substr_count($regenerated, 'class CreateFixtureItemsTable'));
    }

    public function testStrayDuplicateMigrationsForTheSameTableAreRemoved(): void
    {
        $generator = new MigrationGenerator(new IgniteGen(), $this->tmp);

        [$path] = $generator->generate('fixture_items', $this->schema());

        $dir      = dirname($path);
        $stray    = $dir . DIRECTORY_SEPARATOR . '2020-01-01-000001_CreateFixtureItemsTable.php';
        $unrelated = $dir . DIRECTORY_SEPARATOR . '2020-01-01-000002_CreateOtherTable.php';

        file_put_contents($stray, "<?php\n// duplicate class declaration\n");
        file_put_contents($unrelated, "<?php\n// unrelated migration\n");

        $generator->generate('fixture_items', $this->schema());

        $remaining = array_map('basename', glob($dir . '/*.php') ?: []);

        $this->assertNotContains('2020-01-01-000001_CreateFixtureItemsTable.php', $remaining);
        $this->assertContains('2020-01-01-000002_CreateOtherTable.php', $remaining);
        $this->assertContains(basename($path), $remaining);
    }

    public function testMigrationContentMatchesTheSchema(): void
    {
        $generator = new MigrationGenerator(new IgniteGen(), $this->tmp);

        [$path] = $generator->generate('fixture_items', $this->schema());
        $content = (string) file_get_contents($path);

        $this->assertStringContainsString("\$this->forge->addPrimaryKey('item_id');", $content);
        $this->assertStringNotContainsString("addPrimaryKey('id')", $content);
        $this->assertStringContainsString("'item_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true]", $content);
        $this->assertStringContainsString("'name' => ['type' => 'VARCHAR', 'constraint' => 120],", $content);
        $this->assertStringContainsString("'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],", $content);
        $this->assertStringContainsString("'qty' => ['type' => 'INT', 'null' => true, 'default' => 0],", $content);
        $this->assertStringContainsString("'flag' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true],", $content);
        $this->assertStringContainsString("'posted_at' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => new RawSql('CURRENT_TIMESTAMP')],", $content);
        $this->assertStringContainsString("'created_at' => ['type' => 'DATETIME', 'null' => true],", $content);
        $this->assertStringContainsString("'updated_at' => ['type' => 'DATETIME', 'null' => true],", $content);
        $this->assertStringNotContainsString("'default' => 'null'", $content);
        $this->assertStringContainsString('use CodeIgniter\Database\RawSql;', $content);
    }

    public function testMigrationOmitsTimestampColumnsTheTableDoesNotHave(): void
    {
        $schema = $this->schema();
        unset($schema['created_at'], $schema['updated_at']);

        [$path] = (new MigrationGenerator(new IgniteGen(), $this->tmp))->generate('fixture_items', $schema);
        $content = (string) file_get_contents($path);

        $this->assertStringNotContainsString("'created_at'", $content);
        $this->assertStringNotContainsString("'updated_at'", $content);
    }

    public function testModelTimestampsFollowTheSchema(): void
    {
        $modelDir = $this->tmp . '/Models';
        is_dir($modelDir) || mkdir($modelDir, 0755, true);

        (new ModelGenerator(new IgniteGen(), $this->tmp))->generate('fixture_items', $this->schema());

        $with = (string) file_get_contents($modelDir . '/FixtureItemsModel.php');

        $this->assertStringContainsString('protected $useTimestamps = true;', $with);
        $this->assertStringContainsString("protected \$createdField  = 'created_at';", $with);
        $this->assertStringContainsString("protected \$updatedField  = 'updated_at';", $with);
        $this->assertStringContainsString("'created_at'", $with);
        $this->assertStringNotContainsString("'created_at' => ['label'", $with);

        $schema = $this->schema();
        unset($schema['created_at'], $schema['updated_at']);

        (new ModelGenerator(new IgniteGen(), $this->tmp))->generate('fixture_items', $schema);

        $without = (string) file_get_contents($modelDir . '/FixtureItemsModel.php');

        $this->assertStringContainsString('protected $useTimestamps = false;', $without);
        $this->assertStringNotContainsString('createdField', $without);
        $this->assertStringNotContainsString("'created_at'", $without);
    }

    public function testRoutesAndViewsAgreeOnTheSelectedPages(): void
    {
        $routes = (new RouteGenerator(new IgniteGen(), $this->tmp))->generate(
            ['fixture_items'],
            ['fixture_items' => ['pages' => ['list', 'view'], 'requireLogin' => false]]
        );
        $routeContent = (string) file_get_contents($routes);

        $this->assertStringContainsString("group('fixture_items', static function", $routeContent);
        $this->assertStringContainsString("get('/', '\\App\\Controllers\\FixtureItemsController::index')", $routeContent);
        $this->assertStringContainsString("get('view/(:num)', '\\App\\Controllers\\FixtureItemsController::view/$1')", $routeContent);
        $this->assertStringNotContainsString('::add', $routeContent);
        $this->assertStringNotContainsString('::edit', $routeContent);
        $this->assertStringNotContainsString('::delete', $routeContent);

        // Destructive deletes are POST-only, whenever they are emitted.
        $fullRoutes = (new RouteGenerator(new IgniteGen(), $this->tmp))->generate(
            ['fixture_items'],
            ['fixture_items' => ['pages' => ['list', 'add', 'edit', 'view'], 'requireLogin' => false]]
        );
        $fullRouteContent = (string) file_get_contents($fullRoutes);

        $this->assertStringContainsString("post('delete/(:num)', '\\App\\Controllers\\FixtureItemsController::delete/$1')", $fullRouteContent);
        $this->assertStringNotContainsString("get('delete/(:num)'", $fullRouteContent);

        $written = (new ViewGenerator(new IgniteGen(), $this->tmp))->generate(
            'fixture_items',
            $this->schema(),
            ['pages' => ['list', 'view'], 'fields' => [], 'theme' => 'default']
        );

        $viewDir = $this->tmp . '/Views/fixture_items';

        $this->assertContains($viewDir . '/list.php', $written);
        $this->assertContains($viewDir . '/view.php', $written);
        $this->assertFileExists($viewDir . '/list.php');
        $this->assertFileExists($viewDir . '/view.php');
        $this->assertFileDoesNotExist($viewDir . '/add.php');
        $this->assertFileDoesNotExist($viewDir . '/edit.php');

        $list = (string) file_get_contents($viewDir . '/list.php');
        $view = (string) file_get_contents($viewDir . '/view.php');

        $this->assertStringNotContainsString('Add New', $list);
        $this->assertStringNotContainsString('/add', $list);
        $this->assertStringNotContainsString('/edit/', $list);
        $this->assertStringNotContainsString('/delete/', $list);
        $this->assertStringContainsString("site_url('fixture_items/view/'", $list);
        $this->assertStringNotContainsString('href="/', $list);

        $this->assertStringNotContainsString('/edit/', $view);
        $this->assertStringContainsString("site_url('fixture_items'", $view);
        $this->assertStringNotContainsString('href="/', $view);

        // Every action URL in the generated views, and every URL in the
        // shared layout, is built through the CI4 URL helpers so generated
        // pages also work when the app lives under a subfolder base URL.
        (new ViewGenerator(new IgniteGen(), $this->tmp))->generate(
            'fixture_items',
            $this->schema(),
            ['pages' => ['list', 'add', 'edit', 'view'], 'fields' => [], 'theme' => 'default']
        );

        $listFull  = (string) file_get_contents($viewDir . '/list.php');
        $addFull   = (string) file_get_contents($viewDir . '/add.php');
        $editFull  = (string) file_get_contents($viewDir . '/edit.php');
        $viewFull  = (string) file_get_contents($viewDir . '/view.php');
        $layout    = (string) file_get_contents($this->tmp . '/Views/layouts/main.php');

        $this->assertStringContainsString("site_url('fixture_items/add')", $listFull);
        $this->assertStringContainsString("site_url('fixture_items/view/'", $listFull);
        $this->assertStringContainsString("site_url('fixture_items/edit/'", $listFull);
        $this->assertStringContainsString("site_url('fixture_items/delete/'", $listFull);
        $this->assertStringContainsString("site_url('fixture_items/add')", $addFull);
        $this->assertStringContainsString("site_url('fixture_items'", $addFull);
        $this->assertStringContainsString("site_url('fixture_items/edit/'", $editFull);
        $this->assertStringContainsString("site_url('fixture_items'", $editFull);
        $this->assertStringContainsString("site_url('fixture_items'", $viewFull);
        $this->assertStringContainsString("site_url('ignitegen')", $layout);
        $this->assertStringContainsString("site_url('/')", $layout);
        $this->assertStringContainsString("base_url('assets/css/app.css')", $layout);
        $this->assertStringContainsString("base_url('assets/js/app.js')", $layout);

        foreach ([$listFull, $addFull, $editFull, $viewFull, $layout] as $generated) {
            $this->assertStringNotContainsString('href="/', $generated);
            $this->assertStringNotContainsString('action="/', $generated);
        }
    }

    public function testGeneratedViewsEscapeConfiguredLabels(): void
    {
        $fields = [
            'name' => ['label' => 'Qty</th><script>alert(1)</script>', 'input_type' => 'text', 'required' => false],
        ];

        (new ViewGenerator(new IgniteGen(), $this->tmp))->generate(
            'fixture_items',
            $this->schema(),
            ['pages' => ['list', 'add', 'view'], 'fields' => $fields, 'theme' => 'default']
        );

        $viewDir = $this->tmp . '/Views/fixture_items';

        foreach (['list.php', 'view.php', 'add.php'] as $file) {
            $content = (string) file_get_contents($viewDir . '/' . $file);

            $this->assertStringNotContainsString('<script>alert(1)</script>', $content);
            $this->assertStringContainsString('&lt;script&gt;', $content);
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function schema(): array
    {
        return [
            'item_id'    => ['type' => 'int', 'max_length' => 11, 'nullable' => false, 'default' => null, 'primary_key' => true],
            'name'       => ['type' => 'varchar', 'max_length' => 120, 'nullable' => false, 'default' => null, 'primary_key' => false],
            'status'     => ['type' => 'varchar', 'max_length' => 20, 'nullable' => false, 'default' => 'active', 'primary_key' => false],
            'qty'        => ['type' => 'int', 'max_length' => null, 'nullable' => true, 'default' => '0', 'primary_key' => false],
            'flag'       => ['type' => 'tinyint', 'max_length' => 1, 'nullable' => true, 'default' => null, 'primary_key' => false],
            'posted_at'  => ['type' => 'timestamp', 'max_length' => null, 'nullable' => true, 'default' => 'CURRENT_TIMESTAMP', 'primary_key' => false],
            'created_at' => ['type' => 'datetime', 'max_length' => null, 'nullable' => true, 'default' => null, 'primary_key' => false],
            'updated_at' => ['type' => 'datetime', 'max_length' => null, 'nullable' => true, 'default' => null, 'primary_key' => false],
        ];
    }

    private function removeDirectory(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }

        $items = array_diff((array) scandir($path), ['.', '..']);

        foreach ($items as $item) {
            $itemPath = $path . DIRECTORY_SEPARATOR . $item;

            if (is_dir($itemPath)) {
                $this->removeDirectory($itemPath);
            } else {
                @unlink($itemPath);
            }
        }

        @rmdir($path);
    }
}
