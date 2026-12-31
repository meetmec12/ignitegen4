<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * ModelGenerator
 *
 * Generates a CodeIgniter 4 Model file for a given database table.
 */
class ModelGenerator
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
     * @return string[]  Files written
     */
    public function generate(string $table, array $schema, array $options = []): array
    {
        $className  = $this->toStudlyCase($table) . 'Model';
        $primaryKey = $this->detectPrimaryKey($schema);
        $allowedFields = array_filter(
            array_keys($schema),
            fn($col) => $col !== $primaryKey
        );

        $content = $this->buildContent($table, $className, $primaryKey, $allowedFields);

        $filePath = $this->outputPath . '/app/Models/' . $className . '.php';
        $generator = new CodeGenerator();
        $generator->writeWithCustomBlocks($filePath, $content);

        return [$filePath];
    }

    // ----------------------------------------------------------------

    private function buildContent(
        string $table,
        string $className,
        string $primaryKey,
        array  $allowedFields
    ): string {
        $allowed = implode(
            ",\n        ",
            array_map(fn($f) => "'$f'", $allowedFields)
        );

        $start = $this->config->customCodeStart;
        $end   = $this->config->customCodeEnd;

        return <<<PHP
<?php

namespace App\Models;

use CodeIgniter\Model;

class {$className} extends Model
{
    protected \$table      = '{$table}';
    protected \$primaryKey = '{$primaryKey}';

    protected \$useAutoIncrement = true;
    protected \$returnType        = 'array';
    protected \$useSoftDeletes    = false;

    protected \$allowedFields = [
        {$allowed}
    ];

    protected \$useTimestamps = true;
    protected \$createdField  = 'created_at';
    protected \$updatedField  = 'updated_at';

    protected \$validationRules    = [];
    protected \$validationMessages = [];
    protected \$skipValidation     = false;

    {$start}:custom_methods
    // Add your custom model methods here.
    // This block is preserved on every regeneration.
    {$end}
}
PHP;
    }

    private function detectPrimaryKey(array $schema): string
    {
        foreach ($schema as $col => $meta) {
            if (! empty($meta['primary_key'])) {
                return $col;
            }
        }

        return 'id';
    }

    private function toStudlyCase(string $value): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value)));
    }
}
