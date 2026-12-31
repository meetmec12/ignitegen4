<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * MigrationGenerator
 *
 * Generates a CodeIgniter 4 Migration file from a schema snapshot.
 * Useful when scaffolding a new table or documenting an existing schema.
 *
 * The file name is deterministic per table, so regenerating a table
 * rewrites the same migration (through CodeGenerator::writeWithCustomBlocks,
 * preserving custom blocks) instead of adding a second file that would
 * redeclare the same migration class.
 */
class MigrationGenerator
{
    protected IgniteGenConfig $config;
    protected string $appPath;

    public function __construct(IgniteGenConfig $config, string $appPath)
    {
        $this->config  = $config;
        $this->appPath = $appPath;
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
        $fileName  = $this->migrationStamp($table) . '_' . $className . '.php';
        $filePath  = $this->appPath . '/Database/Migrations/' . $fileName;

        $fields    = $this->buildFields($schema);
        $primaryKey = $this->detectPrimaryKey($schema);
        $content   = $this->buildContent($className, $table, $fields, $primaryKey);

        $this->removeDuplicateMigrations($filePath, $className);

        (new CodeGenerator())->writeWithCustomBlocks($filePath, $content);

        return [$filePath];
    }

    // ----------------------------------------------------------------

    /**
     * Deterministic timestamp segment of the migration file name.
     *
     * The stamp is derived from the table name so repeated runs for the same
     * table always target the same file, while different tables keep
     * different stamps.
     */
    private function migrationStamp(string $table): string
    {
        $suffix = str_pad((string) (crc32($table) % 999999), 6, '0', STR_PAD_LEFT);

        return '2024-01-01-' . $suffix;
    }

    /**
     * Delete migration files left behind by earlier runs that declare the
     * same class for this table but use a different file name, keeping the
     * canonical file as the single source of the migration class.
     */
    private function removeDuplicateMigrations(string $canonicalPath, string $className): void
    {
        $dir = dirname($canonicalPath);

        if (! is_dir($dir)) {
            return;
        }

        $pattern = '/^\d{4}-\d{2}-\d{2}-\d{6}_' . preg_quote($className, '/') . '\.php$/';
        $canonical = basename($canonicalPath);

        foreach ((array) scandir($dir) as $entry) {
            if ($entry === $canonical || preg_match($pattern, (string) $entry) !== 1) {
                continue;
            }

            @unlink($dir . '/' . $entry);
        }
    }

    private function buildFields(array $schema): string
    {
        $lines = [];

        foreach ($schema as $col => $meta) {
            // The reserved timestamp columns are emitted separately below
            // so they are never declared twice in the same array literal.
            if (in_array($col, ['created_at', 'updated_at'], true)) {
                continue;
            }

            if (! empty($meta['primary_key'])) {
                $constraint = (int) ($meta['max_length'] ?? 11) ?: 11;
                $lines[]    = "            '{$col}' => ['type' => '" . $this->mapType($meta['type'], null)
                    . "', 'constraint' => {$constraint}, 'unsigned' => true, 'auto_increment' => true],";
                continue;
            }

            $type = $this->mapType($meta['type'], $meta['max_length'] ?? null);

            $definition = "'{$col}' => ['type' => '{$type}'";

            if ($this->needsConstraint($type) && ! empty($meta['max_length'])) {
                $definition .= ", 'constraint' => " . (int) $meta['max_length'];
            }

            if (! empty($meta['nullable'])) {
                $definition .= ", 'null' => true";
            }

            $default = $this->formatDefault($meta['default'] ?? null);

            if ($default !== null) {
                $definition .= ", 'default' => {$default}";
            }

            $lines[] = '            ' . $definition . '],';
        }

        foreach (['created_at', 'updated_at'] as $timestampColumn) {
            if (! isset($schema[$timestampColumn])) {
                continue;
            }

            $meta       = $schema[$timestampColumn];
            $definition = "'{$timestampColumn}' => ['type' => '" . $this->mapType($meta['type'], null) . "'";

            if (! empty($meta['nullable'])) {
                $definition .= ", 'null' => true";
            }

            $default = $this->formatDefault($meta['default'] ?? null);

            if ($default !== null) {
                $definition .= ", 'default' => {$default}";
            }

            $lines[] = '            ' . $definition . '],';
        }

        return implode("\n", $lines);
    }

    /**
     * Whether a mapped column type carries its length as a constraint.
     */
    private function needsConstraint(string $forgeType): bool
    {
        return (bool) preg_match('/CHAR|TEXT|DECIMAL|INT|FLOAT|DOUBLE|ENUM/', $forgeType);
    }

    /**
     * Render a database default as a PHP fragment for the migration.
     *
     * Returns null when no default clause should be emitted (null defaults
     * are covered by the null flag). Numeric defaults become numeric
     * literals, expression defaults become RawSql instances and everything
     * else is emitted as a properly quoted string literal.
     */
    private function formatDefault(mixed $default): ?string
    {
        if ($default === null) {
            return null;
        }

        if (is_int($default) || is_float($default)) {
            return var_export($default, true);
        }

        $value = trim((string) $default);

        if ($value === '') {
            return "''";
        }

        if (is_numeric($value)) {
            return $value;
        }

        if (preg_match('/^[A-Z][A-Z0-9_]*$/', $value) === 1 || str_contains($value, '(')) {
            return 'new RawSql(' . var_export($value, true) . ')';
        }

        return var_export($value, true);
    }

    private function buildContent(string $className, string $table, string $fields, ?string $primaryKey): string
    {
        $primaryKeyLine = $primaryKey !== null
            ? "        \$this->forge->addPrimaryKey('{$primaryKey}');\n"
            : '';

        $rawSqlImport = str_contains($fields, 'new RawSql(')
            ? "use CodeIgniter\\Database\\RawSql;"
            : '';

        $start = $this->config->customCodeStart;
        $end   = $this->config->customCodeEnd;

        return <<<PHP
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
{$rawSqlImport}
class {$className} extends Migration
{
    public function up(): void
    {
        \$this->forge->addField([
{$fields}
        ]);

{$primaryKeyLine}        \$this->forge->createTable('{$table}');
    }

    public function down(): void
    {
        \$this->forge->dropTable('{$table}', true);
    }

    {$start}:custom_methods
    // Add custom migration code here.
    // This block is preserved on every regeneration.
    {$end}
}
PHP;
    }

    /**
     * @return string|null Primary key column, or null when the schema has none.
     */
    private function detectPrimaryKey(array $schema): ?string
    {
        foreach ($schema as $col => $meta) {
            if (! empty($meta['primary_key'])) {
                return $col;
            }
        }

        return null;
    }

    private function mapType(string $dbType, ?int $length): string
    {
        unset($length);

        return match (true) {
            str_contains($dbType, 'tinyint')    => 'TINYINT',
            str_contains($dbType, 'smallint')   => 'SMALLINT',
            str_contains($dbType, 'mediumint')  => 'MEDIUMINT',
            str_contains($dbType, 'bigint')     => 'BIGINT',
            str_contains($dbType, 'int')       => 'INT',
            str_contains($dbType, 'varchar')    => 'VARCHAR',
            str_contains($dbType, 'tinytext')  => 'TINYTEXT',
            str_contains($dbType, 'mediumtext') => 'MEDIUMTEXT',
            str_contains($dbType, 'longtext')   => 'LONGTEXT',
            str_contains($dbType, 'text')      => 'TEXT',
            str_contains($dbType, 'char')      => 'CHAR',
            str_contains($dbType, 'decimal')   => 'DECIMAL',
            str_contains($dbType, 'numeric')   => 'DECIMAL',
            str_contains($dbType, 'double')    => 'DOUBLE',
            str_contains($dbType, 'float')     => 'FLOAT',
            str_contains($dbType, 'datetime')  => 'DATETIME',
            str_contains($dbType, 'timestamp') => 'TIMESTAMP',
            str_contains($dbType, 'time')      => 'TIME',
            str_contains($dbType, 'date')      => 'DATE',
            default                            => strtoupper($dbType),
        };
    }

    private function toStudlyCase(string $value): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value)));
    }
}
