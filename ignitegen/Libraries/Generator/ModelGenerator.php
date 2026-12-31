<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * ModelGenerator
 *
 * Generates a CodeIgniter 4 Model file for a given database table,
 * deriving validation rules from the schema and applying any field
 * configuration saved through the IgniteGen UI.
 */
class ModelGenerator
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
     * @param  array  $options Keys: fields (per-field UI config)
     * @return string[]  Files written
     */
    public function generate(string $table, array $schema, array $options = []): array
    {
        $className     = $this->toStudlyCase($table) . 'Model';
        $primaryKey    = $this->detectPrimaryKey($schema);
        $fieldConfigs  = is_array($options['fields'] ?? null) ? $options['fields'] : [];
        $hasTimestamps = isset($schema['created_at'], $schema['updated_at']);

        $allowedFields = [];

        foreach (array_keys($schema) as $col) {
            if ($col === $primaryKey) {
                continue;
            }

            // Timestamp columns are managed by the model itself and only
            // belong in allowedFields when timestamp tracking is enabled.
            if (in_array($col, ['created_at', 'updated_at'], true) && ! $hasTimestamps) {
                continue;
            }

            $allowedFields[] = $col;
        }

        $content = $this->buildContent(
            $table,
            $className,
            $primaryKey,
            $allowedFields,
            $schema,
            $fieldConfigs,
            $hasTimestamps
        );

        $filePath  = $this->appPath . '/Models/' . $className . '.php';
        $generator = new CodeGenerator();
        $generator->writeWithCustomBlocks($filePath, $content);

        return [$filePath];
    }

    // ----------------------------------------------------------------

    /**
     * @param array<string>            $allowedFields
     * @param array<string, array>     $schema
     * @param array<string, array>     $fieldConfigs
     */
    private function buildContent(
        string $table,
        string $className,
        string $primaryKey,
        array $allowedFields,
        array $schema,
        array $fieldConfigs,
        bool $hasTimestamps
    ): string {
        $allowed = implode(
            ",\n        ",
            array_map(static fn ($f) => "'$f'", $allowedFields)
        );

        $validationRules = $this->buildValidationRules($primaryKey, $schema, $fieldConfigs);

        // Timestamps are only enabled when the table really carries both
        // created_at and updated_at columns; otherwise BaseModel would try
        // to write to columns that do not exist.
        $timestampBlock = $hasTimestamps
            ? "    protected \$useTimestamps = true;\n    protected \$createdField  = 'created_at';\n"
                . "    protected \$updatedField  = 'updated_at';\n"
            : "    protected \$useTimestamps = false;\n";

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

{$timestampBlock}{$validationRules}
    protected \$validationMessages = [];
    protected \$skipValidation     = false;

    {$start}:custom_methods
    // Add your custom model methods here.
    // This block is preserved on every regeneration.
    {$end}
}
PHP;
    }

    /**
     * Build the \$validationRules block for the model.
     *
     * Rules are derived from the schema and then overridden by any field
     * configuration saved in the UI:
     *  - required   — column is NOT NULL without a database default, or the
     *                 field is flagged required in the UI. Unchecking the
     *                 UI flag on a NOT NULL column still emits "required".
     *  - max_length — string columns that report a length.
     *  - integer / decimal — numeric column types.
     *  - valid_email / valid_date — input types chosen in the UI.
     *
     * permitted_char_set is never emitted automatically: the generator
     * cannot tell which character repertoire a column actually accepts.
     *
     * @param  string                 $primaryKey
     * @param  array<string, array>   $schema
     * @param  array<string, array>   $fieldConfigs
     */
    private function buildValidationRules(string $primaryKey, array $schema, array $fieldConfigs): string
    {
        $lines = [];

        foreach ($schema as $col => $meta) {
            if ($col === $primaryKey || in_array($col, ['created_at', 'updated_at'], true)) {
                continue;
            }

            $stored = isset($fieldConfigs[$col]) && is_array($fieldConfigs[$col]) ? $fieldConfigs[$col] : [];
            $rules  = [];

            $required = ! empty($stored['required'])
                || (! (bool) ($meta['nullable'] ?? true) && ($meta['default'] ?? null) === null);

            if ($required) {
                $rules[] = 'required';
            }

            $type      = strtolower((string) ($meta['type'] ?? ''));
            $maxLength = (int) ($meta['max_length'] ?? 0);

            if (str_contains($type, 'char') || str_contains($type, 'text')) {
                if ($maxLength > 0) {
                    $rules[] = 'max_length[' . $maxLength . ']';
                }
            } elseif (str_contains($type, 'int')) {
                $rules[] = 'integer';
            } elseif (str_contains($type, 'decimal') || str_contains($type, 'numeric')
                || str_contains($type, 'float') || str_contains($type, 'double')
            ) {
                $rules[] = 'decimal';
            }

            $inputType = (string) ($stored['input_type'] ?? '');

            if ($inputType === 'email') {
                $rules[] = 'valid_email';
            } elseif ($inputType === 'date') {
                $rules[] = 'valid_date';
            }

            $label = trim((string) ($stored['label'] ?? ''));

            if ($label === '') {
                $label = ucwords(str_replace('_', ' ', $col));
            }

            $label  = addcslashes($label, "'\\");
            $rule   = $rules === [] ? '' : implode('|', $rules);
            $lines[] = "        '{$col}' => ['label' => '{$label}', 'rules' => '{$rule}'],";
        }

        if ($lines === []) {
            return '    protected $validationRules    = [];';
        }

        return "    protected \$validationRules    = [\n" . implode("\n", $lines) . "\n    ];";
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
