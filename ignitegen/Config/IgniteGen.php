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
     * Where generated application files are written.
     *
     * 'app' (default) writes straight into the live application:
     * app/Models/, app/Controllers/, app/Views/<table>/,
     * app/Database/Migrations/ and app/Config/Routes-Generated.php.
     *
     * Any other value is treated as a folder relative to the project root,
     * and generation exports a full application skeleton under <path>/app/.
     */
    public string $outputPath = 'app';

    /**
     * File (inside the application namespace root) that receives the
     * generated route definitions. Loaded from app/Config/Routes.php.
     */
    public string $generatedRoutesFile = 'Config/Routes-Generated.php';

    /**
     * Filter alias applied to generated route groups when a table is
     * configured to require login. CodeIgniter Shield registers this alias.
     */
    public string $authFilterAlias = 'session';

    /**
     * Custom code block labels that the generator rewrites from the saved
     * per-table settings while their machine marker line is intact.
     */
    public array $machineOwnedBlocks = [
        'after_add_success_mail',
        'after_edit_success_mail',
    ];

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
