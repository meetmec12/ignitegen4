<?php

namespace IgniteGen\Libraries\Generator;

use IgniteGen\Config\IgniteGen as IgniteGenConfig;

/**
 * CodeGenerator
 *
 * Orchestrates code generation for a single table.
 * Calls individual generators (Model, Controller, Views, Routes, Migration)
 * and writes output into the application directory derived from the
 * configured output path.
 *
 * Custom code blocks (// BEGIN CUSTOM … // END CUSTOM) are preserved
 * on every regeneration, both as plain comment markers inside PHP code and
 * as PHP islands inside generated views.
 */
class CodeGenerator
{
    /**
     * Marker comment shipped inside generated mail notification blocks.
     *
     * While the marker line is present, the block is treated as
     * machine-owned: regeneration rewrites it from the saved mail settings.
     * Removing the line hands the block to the developer, and from then on
     * the block is preserved verbatim like any other custom block.
     */
    public const MACHINE_BLOCK_MARKER = '// Machine-generated mail notification — remove this line to take ownership of this block.';

    protected IgniteGenConfig $config;
    protected string $appPath;

    public function __construct()
    {
        $this->config  = config('IgniteGen');
        $this->appPath = $this->resolveAppPath($this->config->outputPath);
    }

    /**
     * Directory that plays the role of the application root (app/)
     * for the current output configuration.
     */
    public function getAppPath(): string
    {
        return $this->appPath;
    }

    /**
     * Generate all files for a table.
     *
     * @param  string $table   Table name
     * @param  array  $schema  Schema array from SchemaReader::getColumns()
     * @param  array  $options Generator options: pages, fields, theme, require_login
     * @return array<string>   List of files written
     */
    public function generate(string $table, array $schema, array $options = []): array
    {
        $written = [];

        $generators = [
            new ModelGenerator($this->config, $this->appPath),
            new ControllerGenerator($this->config, $this->appPath),
            new ViewGenerator($this->config, $this->appPath),
            new MigrationGenerator($this->config, $this->appPath),
        ];

        foreach ($generators as $generator) {
            $files   = $generator->generate($table, $schema, $options);
            $written = array_merge($written, $files);
        }

        return $written;
    }

    /**
     * Rewrite the generated routes file for the given set of tables.
     *
     * The file is rebuilt from scratch on every run, except for the
     * custom_routes custom block, which is carried over verbatim.
     *
     * @param  array<string>               $tables       Tables marked as generated
     * @param  array<string, array<string, mixed>> $tableConfigs Per-table config: pages, requireLogin
     * @return string Absolute path of the written file
     */
    public function generateRoutes(array $tables, array $tableConfigs): string
    {
        return (new RouteGenerator($this->config, $this->appPath))->generate($tables, $tableConfigs);
    }

    /**
     * Write a file, preserving any custom code blocks that already exist.
     *
     * @param string $path      Absolute file path
     * @param string $content   New file content (without custom blocks)
     */
    public function writeWithCustomBlocks(string $path, string $content): void
    {
        $existing = file_exists($path) ? (string) file_get_contents($path) : '';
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
     * Resolve the application directory for an output path value.
     *
     * 'app' targets the live application itself; any other folder is
     * treated as an export root that receives its own app/ directory.
     */
    private function resolveAppPath(string $outputPath): string
    {
        $outputPath = trim(str_replace(['\\', '/'], '/', $outputPath), '/.');

        if ($outputPath === '' || $outputPath === 'app') {
            return rtrim(ROOTPATH, '/\\') . '/app';
        }

        return rtrim(ROOTPATH, '/\\') . '/' . $outputPath . '/app';
    }

    /**
     * Extract all custom code blocks from existing file content.
     *
     * Two marker forms are understood:
     *  - plain comment markers inside PHP code: BEGIN CUSTOM:label … END CUSTOM
     *  - PHP islands inside generated views, where each marker is wrapped in
     *    its own short PHP echo-comment island around the same comment text.
     *
     * @return array<string, string>  Map of block label => full block text, markers included
     */
    private function extractCustomBlocks(string $content): array
    {
        $start = preg_quote($this->config->customCodeStart, '/');
        $end   = preg_quote($this->config->customCodeEnd, '/');

        $wrapped = "/<\\?php\\s*{$start}:([^\\n?]+?)\\s*\\?>(.*?)<\\?php\\s*{$end}\\s*\\?>/s";
        $plain   = "/{$start}:([^\\n]+)\\n(.*?){$end}/s";

        $blocks = [];

        foreach ([$wrapped, $plain] as $pattern) {
            preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);

            foreach ($matches as $match) {
                // Wrapped markers are captured first, so the plain pattern can
                // never override them; a plain match inside a wrapped block
                // only carries the closing-tag tail in its label and is dropped.
                $label = trim((string) preg_replace('/\?>\s*$/', '', trim($match[1])));

                if ($label === '' || isset($blocks[$label])) {
                    continue;
                }

                $blocks[$label] = $match[0];
            }
        }

        return $blocks;
    }

    /**
     * Inject previously extracted custom blocks back into new content.
     *
     * Blocks whose label still exists in the new template replace the
     * template block. Blocks with a label the template no longer carries
     * are re-appended (before the final closing brace of class files) so
     * user code is never silently dropped.
     *
     * @param string               $content   New generated content
     * @param array<string,string> $blocks    Preserved blocks, markers included
     */
    private function injectCustomBlocks(string $content, array $blocks): string
    {
        foreach ($blocks as $label => $block) {
            $label = trim((string) $label);

            if ($this->isMachineOwnedBlock($label, $block)) {
                continue;
            }

            if (! $this->blockHasUserCode($block)) {
                continue;
            }

            $replaced = $this->replaceLabeledBlock($content, $label, $block);

            if ($replaced !== null) {
                $content = $replaced;
                continue;
            }

            $content = $this->appendBlock($content, $block);
        }

        return $content;
    }

    /**
     * Replace the template block carrying $label with the preserved block.
     * Returns null when the new template has no block with that label.
     */
    private function replaceLabeledBlock(string $content, string $label, string $block): ?string
    {
        $start  = preg_quote($this->config->customCodeStart, '/');
        $end    = preg_quote($this->config->customCodeEnd, '/');
        $labelQ = preg_quote($label, '/');

        $patterns = [
            "/<\\?php\\s*{$start}:{$labelQ}\\s*\\?>.*?<\\?php\\s*{$end}\\s*\\?>/s",
            "/{$start}:{$labelQ}\\n.*?{$end}/s",
        ];

        foreach ($patterns as $pattern) {
            $updated = preg_replace_callback($pattern, static fn () => $block, $content, 1);

            if (is_string($updated) && $updated !== $content) {
                return $updated;
            }
        }

        return null;
    }

    /**
     * Re-append a preserved block that the template no longer declares.
     */
    private function appendBlock(string $content, string $block): string
    {
        $trimmed = rtrim($content);

        if (str_ends_with($trimmed, '}')) {
            $pos     = (int) strrpos($trimmed, '}');
            $content = substr($trimmed, 0, $pos) . "\n\n    " . $block . "\n" . substr($trimmed, $pos) . "\n";
        } else {
            $content = $trimmed . "\n" . $block . "\n";
        }

        return $content;
    }

    /**
     * Whether a preserved block is still machine-owned and should be
     * regenerated from the saved settings instead of carried over.
     */
    private function isMachineOwnedBlock(string $label, string $block): bool
    {
        return in_array($label, $this->config->machineOwnedBlocks, true)
            && str_contains($block, self::MACHINE_BLOCK_MARKER);
    }

    /**
     * Whether a preserved block contains anything beyond its own markers.
     */
    private function blockHasUserCode(string $block): bool
    {
        $start = preg_quote($this->config->customCodeStart, '/');
        $end   = preg_quote($this->config->customCodeEnd, '/');

        $inner = preg_replace("/<\\?php\\s*{$start}:[^\\n?]*\\?>/s", '', $block) ?? $block;
        $inner = preg_replace("/<\\?php\\s*{$end}\\s*\\?>/s", '', $inner) ?? $inner;
        $inner = preg_replace("/{$start}:[^\\n]*/", '', $inner) ?? $inner;
        $inner = preg_replace("/{$end}/", '', $inner) ?? $inner;
        $inner = str_replace(['<?php', '?>'], '', $inner);
        $inner = str_replace(['/', '*'], '', $inner);

        return trim(preg_replace('/\s+/', '', $inner) ?? '') !== '';
    }
}
