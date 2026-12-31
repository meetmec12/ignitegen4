<?php

namespace IgniteGen\Libraries\Schema;

use CodeIgniter\Database\BaseConnection;

/**
 * SchemaReader
 *
 * Reads MySQL database metadata (tables, columns, indexes, foreign keys)
 * and returns it as plain PHP arrays consumed by the generator.
 */
class SchemaReader
{
    protected BaseConnection $db;

    public function __construct(BaseConnection $db)
    {
        $this->db = $db;
    }

    /**
     * Return all table names in the connected database.
     *
     * @return string[]
     */
    public function getTables(): array
    {
        return $this->db->listTables();
    }

    /**
     * Return column metadata for a given table.
     *
     * @return array<string, array{name: string, type: string, max_length: int|null, nullable: bool, default: mixed, primary_key: bool}>
     */
    public function getColumns(string $table): array
    {
        $fields = $this->db->getFieldData($table);
        $result = [];

        foreach ($fields as $field) {
            $result[$field->name] = [
                'name'        => $field->name,
                'type'        => $field->type,
                'max_length'  => $field->max_length ?? null,
                'nullable'    => isset($field->nullable) ? (bool) $field->nullable : true,
                'default'     => $field->default ?? null,
                'primary_key' => isset($field->primary_key) ? (bool) $field->primary_key : false,
            ];
        }

        return $result;
    }

    /**
     * Return foreign key relationships for a table by querying
     * information_schema directly (CI4 does not expose FK metadata natively).
     *
     * @return array<array{column: string, ref_table: string, ref_column: string}>
     */
    public function getForeignKeys(string $table): array
    {
        $dbName = $this->db->getDatabase();

        $query = $this->db->query("
            SELECT
                kcu.COLUMN_NAME        AS `column`,
                kcu.REFERENCED_TABLE_NAME  AS ref_table,
                kcu.REFERENCED_COLUMN_NAME AS ref_column
            FROM
                information_schema.KEY_COLUMN_USAGE kcu
            JOIN
                information_schema.TABLE_CONSTRAINTS tc
                ON tc.CONSTRAINT_NAME = kcu.CONSTRAINT_NAME
                AND tc.TABLE_SCHEMA   = kcu.TABLE_SCHEMA
            WHERE
                tc.CONSTRAINT_TYPE   = 'FOREIGN KEY'
                AND kcu.TABLE_SCHEMA  = ?
                AND kcu.TABLE_NAME    = ?
        ", [$dbName, $table]);

        return $query ? $query->getResultArray() : [];
    }

    /**
     * Return a full schema snapshot of all tables.
     *
     * @return array<string, array{columns: array, foreign_keys: array}>
     */
    public function getFullSchema(): array
    {
        $schema = [];

        foreach ($this->getTables() as $table) {
            $schema[$table] = [
                'columns'      => $this->getColumns($table),
                'foreign_keys' => $this->getForeignKeys($table),
            ];
        }

        return $schema;
    }
}
