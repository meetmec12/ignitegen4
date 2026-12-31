<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * CodeGenerator
 *
 * Orchestrates code generation for a single table.
 * Calls individual generators (Model, Controller, Views, Routes, Migration)
 * and writes output to the configured output path.
 *
 * Custom code blocks (// BEGIN CUSTOM … // END CUSTOM) are preserved
 * on every regeneration.
 */
class CodeGenerator
{
    protected IgniteGenConfig $config;
    protected string $outputPath;

    public function __construct()
    {
        $this->config     = config('IgniteGen');
        $this->outputPath = ROOTPATH . $this->config->outputPath;
    }

    /**
     * Generate all files for a table.
     *
     * @param  string $table   Table name
     * @param  array  $schema  Schema array from SchemaReader::getColumns()
     * @param  array  $options Generator options (pages to generate, theme, etc.)
     * @return array<string>   List of files written
     */
    public function generate(string $table, array $schema, array $options = []): array
    {
        $written = [];

        $generators = [
            new ModelGenerator($this->config, $this->outputPath),
            new ControllerGenerator($this->config, $this->outputPath),
            new ViewGenerator($this->config, $this->outputPath),
            new MigrationGenerator($this->config, $this->outputPath),
        ];

        foreach ($generators as $generator) {
            $files = $generator->generate($table, $schema, $options);
            $written = array_merge($written, $files);
        }

        return $written;
    }

    /**
     * Write a file, preserving any custom code blocks that already exist.
     *
     * @param string $path      Absolute file path
     * @param string $content   New file content (without custom blocks)
     */
    public function writeWithCustomBlocks(string $path, string $content): void
    {
        $existing = file_exists($path) ? file_get_contents($path) : '';
        $preserved = $this->extractCustomBlocks($existing);

        $content = $this->injectCustomBlocks($content, $preserved);

        $dir = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($path, $content);
    }

    // ----------------------------------------------------------------
    // Private helpers
    // ----------------------------------------------------------------

    /**
     * Extract all custom code blocks from existing file content.
     *
     * @return array<string, string>  Map of block label => block content
     */
    private function extractCustomBlocks(string $content): array
    {
        $start   = preg_quote($this->config->customCodeStart, '/');
        $end     = preg_quote($this->config->customCodeEnd, '/');
        $pattern = "/{$start}:([^\n]+)\n(.*?){$end}/s";

        preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);

        $blocks = [];
        foreach ($matches as $match) {
            $label          = trim($match[1]);
            $blocks[$label] = $match[2];
        }

        return $blocks;
    }

    /**
     * Inject previously extracted custom blocks back into new content.
     *
     * @param string               $content   New generated content
     * @param array<string,string> $blocks    Preserved blocks
     */
    private function injectCustomBlocks(string $content, array $blocks): string
    {
        foreach ($blocks as $label => $blockContent) {
            $start   = $this->config->customCodeStart . ':' . $label;
            $end     = $this->config->customCodeEnd;
            $pattern = '/' . preg_quote($start, '/') . "\n.*?" . preg_quote($end, '/') . '/s';
            $replacement = $start . "\n" . $blockContent . $end;
            $content = preg_replace($pattern, $replacement, $content);
        }

        return $content;
    }
}
