<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * MigrationGenerator
 *
 * Generates a CodeIgniter 4 Migration file from a schema snapshot.
 * Useful when scaffolding a new table or documenting an existing schema.
 */
class MigrationGenerator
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
     * @param  array  $schema  Columns from SchemaReader::getColumns()
     * @param  array  $options
     * @return string[]
     */
    public function generate(string $table, array $schema, array $options = []): array
    {
        $className = 'Create' . $this->toStudlyCase($table) . 'Table';
        $timestamp = date('Y-m-d-His');
        $fileName  = $timestamp . '_' . $className . '.php';
        $filePath  = $this->outputPath . '/app/Database/Migrations/' . $fileName;

        $fields    = $this->buildFields($schema);
        $content   = $this->buildContent($className, $table, $fields);

        $dir = dirname($filePath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($filePath, $content);

        return [$filePath];
    }

    // ----------------------------------------------------------------

    private function buildFields(array $schema): string
    {
        $lines = [];

        foreach ($schema as $col => $meta) {
            $type       = $this->mapType($meta['type'], $meta['max_length'] ?? null);
            $constraint = $meta['max_length'] ? ", 'constraint' => {$meta['max_length']}" : '';
            $null       = $meta['nullable'] ? ", 'null' => true" : '';
            $default    = $meta['default'] !== null ? ", 'default' => '{$meta['default']}'" : '';
            $unsigned   = str_contains(strtolower($meta['type']), 'int') ? ", 'unsigned' => true" : '';

            if (! empty($meta['primary_key'])) {
                $lines[] = "            '{$col}' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],";
            } else {
                $lines[] = "            '{$col}' => ['type' => '{$type}'{$constraint}{$null}{$default}],";
            }
        }

        return implode("\n", $lines);
    }

    private function buildContent(string $className, string $table, string $fields): string
    {
        return <<<PHP
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class {$className} extends Migration
{
    public function up(): void
    {
        \$this->forge->addField([
{$fields}
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        \$this->forge->addPrimaryKey('id');
        \$this->forge->createTable('{$table}');
    }

    public function down(): void
    {
        \$this->forge->dropTable('{$table}');
    }
}
PHP;
    }

    private function mapType(string $dbType, ?int $length): string
    {
        return match (true) {
            str_contains($dbType, 'int')      => 'INT',
            str_contains($dbType, 'varchar')  => 'VARCHAR',
            str_contains($dbType, 'text')     => 'TEXT',
            str_contains($dbType, 'decimal')  => 'DECIMAL',
            str_contains($dbType, 'float')    => 'FLOAT',
            str_contains($dbType, 'datetime') => 'DATETIME',
            str_contains($dbType, 'date')     => 'DATE',
            str_contains($dbType, 'tinyint')  => 'TINYINT',
            default                           => strtoupper($dbType),
        };
    }

    private function toStudlyCase(string $value): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value)));
    }
}
