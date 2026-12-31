<?php

namespace IgniteGen\Libraries;

/**
 * ConfigStore
 *
 * Simple persistent key/value store backed by a JSON file.
 * Stores IgniteGen UI configuration between requests.
 */
class ConfigStore
{
    private static string $filePath = WRITEPATH . 'ignitegen_config.json';

    // BEGIN CUSTOM:configstore_path
    // END CUSTOM:configstore_path

    /**
     * Return the full configuration array.
     * Malformed or unreadable JSON is treated as an empty config.
     */
    public static function all(): array
    {
        if (! file_exists(static::$filePath)) {
            return [];
        }

        $json = @file_get_contents(static::$filePath);

        if ($json === false || $json === '') {
            return [];
        }

        $data = json_decode($json, true);

        return is_array($data) ? $data : [];
    }

    /**
     * Return the value for a top-level key, or $default if absent.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::all();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    /**
     * Set a top-level key and persist the full array back to disk.
     */
    public static function set(string $key, mixed $value): void
    {
        $dir = dirname(static::$filePath);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $all       = static::all();
        $all[$key] = $value;

        static::write($all);
    }

    /**
     * Encode and persist the configuration atomically:
     * write to a temp file next to the target, then rename it into place.
     */
    private static function write(array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            return;
        }

        $tempPath = static::$filePath . '.' . getmypid() . '.tmp';

        if (@file_put_contents($tempPath, $json) === false) {
            return;
        }

        if (! @rename($tempPath, static::$filePath)) {
            @unlink($tempPath);
        }
    }
}
