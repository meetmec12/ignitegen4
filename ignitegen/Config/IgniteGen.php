<?php

namespace IgniteGen\Config;

use CodeIgniter\Config\BaseConfig;

class IgniteGen extends BaseConfig
{
    /**
     * Enable or disable the IgniteGen web UI.
     * Set to false in production once your app is generated.
     */
    public bool $enabled = true;

    /**
     * Route prefix for the IgniteGen web UI.
     * Access it at: http://yourapp.com/{uiPrefix}
     */
    public string $uiPrefix = 'ignitegen';

    /**
     * Secret key required to access the IgniteGen UI.
     * Loaded from .env: ignitegen.adminKey
     */
    public string $adminKey = '';

    /**
     * Directory where generated application files are written.
     * Relative to the project root.
     */
    public string $outputPath = 'generated';

    /**
     * Custom code protection tags.
     * Code between these markers is preserved during regeneration.
     */
    public string $customCodeStart = '// BEGIN CUSTOM';
    public string $customCodeEnd   = '// END CUSTOM';

    /**
     * Bootstrap theme to use in generated views.
     * Must match a folder name under resources/scss/themes/
     */
    public string $defaultTheme = 'default';

    /**
     * Supported Bootstrap 5 themes.
     */
    public array $themes = [
        'default'  => 'IgniteGen Default',
        'dark'     => 'Dark Mode',
        'minimal'  => 'Minimal',
    ];
}
