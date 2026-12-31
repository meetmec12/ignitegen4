<?php

declare(strict_types=1);

namespace Tests;

use IgniteGen\Config\IgniteGen;
use IgniteGen\Libraries\Generator\CodeGenerator;
use IgniteGen\Libraries\Generator\ModelGenerator;
use IgniteGen\Libraries\Generator\RouteGenerator;
use PHPUnit\Framework\TestCase;

/**
 * Verifies that labeled custom blocks survive regeneration and that the
 * generated routes file is rewritten idempotently while keeping manual
 * routes added inside its custom_routes block.
 */
final class CustomBlockPreservationTest extends TestCase
{
    private string $tmp;

    protected function setUp(): void
    {
        $this->tmp = rtrim(sys_get_temp_dir(), '/\\')
            . DIRECTORY_SEPARATOR . 'ignitegen-test-' . getmypid();

        if (! is_dir($this->tmp)) {
            mkdir($this->tmp . '/Models', 0755, true);
        }
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->tmp);
    }

    public function testLabeledBlocksSurviveRegeneration(): void
    {
        $path = $this->tmp . '/Sample.php';

        // Simulate the output of a previous run that the user edited.
        file_put_contents($path, <<<'PHP'
<?php

class Sample
{
    // BEGIN CUSTOM:custom_methods
    public function keepMe(): bool
    {
        return true;
    }
    // END CUSTOM
}
PHP);

        $template = <<<'PHP'
<?php

class Sample
{
    // BEGIN CUSTOM:custom_methods
    // Add your custom methods here.
    // END CUSTOM
}
PHP;

        (new CodeGenerator())->writeWithCustomBlocks($path, $template);
        $content = (string) file_get_contents($path);

        $this->assertStringContainsString('public function keepMe(): bool', $content);
        $this->assertStringNotContainsString('Add your custom methods here.', $content);
        $this->assertSame(1, substr_count($content, 'BEGIN CUSTOM:custom_methods'));
        $this->assertSame(1, substr_count($content, 'END CUSTOM'));
    }

    public function testBlocksWithLabelsMissingFromTheTemplateAreKept(): void
    {
        $path = $this->tmp . '/Extra.php';

        file_put_contents($path, <<<'PHP'
<?php

class Extra
{
    // BEGIN CUSTOM:user_added
    public function extra(): string
    {
        return 'user code';
    }
    // END CUSTOM
}
PHP);

        $template = <<<'PHP'
<?php

class Extra
{
    // BEGIN CUSTOM:custom_methods
    // placeholder
    // END CUSTOM
}
PHP;

        (new CodeGenerator())->writeWithCustomBlocks($path, $template);
        $content = (string) file_get_contents($path);

        $this->assertStringContainsString('public function extra(): string', $content);
        $this->assertSame(1, substr_count($content, 'BEGIN CUSTOM:user_added'));
    }

    public function testViewBlocksWrappedInPhpIslandsSurviveRegeneration(): void
    {
        $path = $this->tmp . '/list.php';

        file_put_contents($path, <<<'PHP'
<?= $this->extend('layouts/main') ?>
<?php // BEGIN CUSTOM:before_table ?>
<p class="user-markup">kept</p>
<?php // END CUSTOM ?>
<?= $this->endSection() ?>
PHP);

        $template = <<<'PHP'
<?= $this->extend('layouts/main') ?>
<?php // BEGIN CUSTOM:before_table ?>
<?php // END CUSTOM ?>
<?= $this->endSection() ?>
PHP;

        (new CodeGenerator())->writeWithCustomBlocks($path, $template);
        $content = (string) file_get_contents($path);

        $this->assertStringContainsString('<p class="user-markup">kept</p>', $content);
        $this->assertSame(1, substr_count($content, 'BEGIN CUSTOM:before_table'));
        $this->assertSame(1, substr_count($content, 'END CUSTOM'));
    }

    public function testRoutesFileIsIdempotentAndKeepsCustomRoutes(): void
    {
        $generator = new RouteGenerator(new IgniteGen(), $this->tmp);

        $tables  = ['users', 'products'];
        $configs = [
            'users'    => ['pages' => ['list', 'add', 'edit', 'view'], 'requireLogin' => true],
            'products' => ['pages' => ['list', 'view'], 'requireLogin' => false],
        ];

        $path = $generator->generate($tables, $configs);
        $this->assertFileExists($path);

        $content = (string) file_get_contents($path);
        $this->assertStringContainsString("group('users', ['filter' => 'session']", $content);
        $this->assertStringContainsString("group('products', static function", $content);
        $this->assertStringContainsString("'add', '\\App\\Controllers\\UsersController::add'", $content);
        $this->assertStringContainsString("'view/(:num)', '\\App\\Controllers\\ProductsController::view/$1'", $content);
        $this->assertStringNotContainsString("'add', '\\App\\Controllers\\ProductsController::add'", $content);
        $this->assertSame(2, substr_count($content, '// Generated routes for the'));

        // A manual route is added inside the preserved block.
        $manual = '$routes->get(\'reports\', \'\\App\\Controllers\\Reports::index\');';
        $content = str_replace(
            '// BEGIN CUSTOM:custom_routes',
            '// BEGIN CUSTOM:custom_routes' . "\n" . $manual,
            $content
        );
        file_put_contents($path, $content);

        // Regenerating with a smaller table set drops the products group
        // but keeps the manual route and stays free of duplicates.
        $generator->generate(['users'], ['users' => $configs['users']]);

        $regenerated = (string) file_get_contents($path);
        $this->assertStringContainsString($manual, $regenerated);
        $this->assertStringNotContainsString('ProductsController', $regenerated);
        $this->assertSame(1, substr_count($regenerated, '// Generated routes for the'));
        $this->assertSame(1, substr_count($regenerated, "group('users'"));
    }

    public function testModelValidationRulesDeriveFromSchemaAndUiOverrides(): void
    {
        $schema = [
            'id'    => ['type' => 'int', 'max_length' => 11, 'nullable' => false, 'default' => null, 'primary_key' => true],
            'name'  => ['type' => 'varchar', 'max_length' => 120, 'nullable' => false, 'default' => null, 'primary_key' => false],
            'email' => ['type' => 'varchar', 'max_length' => 190, 'nullable' => true, 'default' => null, 'primary_key' => false],
            'age'   => ['type' => 'int', 'max_length' => null, 'nullable' => true, 'default' => '0', 'primary_key' => false],
            'price' => ['type' => 'decimal', 'max_length' => null, 'nullable' => true, 'default' => null, 'primary_key' => false],
        ];

        $fields = [
            'name'  => ['label' => 'Full Name', 'input_type' => 'text', 'required' => true],
            'email' => ['label' => 'Email', 'input_type' => 'email', 'required' => false],
        ];

        (new ModelGenerator(new IgniteGen(), $this->tmp))->generate(
            'sample_items',
            $schema,
            ['fields' => $fields]
        );

        $content = (string) file_get_contents($this->tmp . '/Models/SampleItemsModel.php');

        $this->assertStringContainsString('namespace App\Models;', $content);
        $this->assertStringContainsString("protected \$table      = 'sample_items';", $content);
        $this->assertStringContainsString("'name' => ['label' => 'Full Name', 'rules' => 'required|max_length[120]'],", $content);
        $this->assertStringContainsString("'email' => ['label' => 'Email', 'rules' => 'max_length[190]|valid_email'],", $content);
        $this->assertStringContainsString("'age' => ['label' => 'Age', 'rules' => 'integer'],", $content);
        $this->assertStringContainsString("'price' => ['label' => 'Price', 'rules' => 'decimal'],", $content);
        $this->assertStringNotContainsString('permitted_char_set', $content);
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
