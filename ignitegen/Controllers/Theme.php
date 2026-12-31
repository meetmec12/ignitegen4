<?php

namespace IgniteGen\Controllers;

use CodeIgniter\Controller;
use IgniteGen\Libraries\ConfigStore;

/**
 * Theme Controller
 *
 * Displays available Bootstrap 5 themes and persists the user's choice.
 */
class Theme extends Controller
{
    // BEGIN CUSTOM:theme_properties
    // END CUSTOM:theme_properties

    public function index(): string
    {
        // BEGIN CUSTOM:theme_list
        $themes = [
            [
                'id'          => 'default',
                'name'        => 'Default',
                'description' => 'Clean default Bootstrap 5 theme',
            ],
            [
                'id'          => 'dark',
                'name'        => 'Dark',
                'description' => 'Dark mode Bootstrap 5 theme',
            ],
            [
                'id'          => 'flatly',
                'name'        => 'Flatly',
                'description' => 'Flat design Bootstrap 5 theme',
            ],
            [
                'id'          => 'cerulean',
                'name'        => 'Cerulean',
                'description' => 'A calm blue-sky Bootstrap 5 theme',
            ],
        ];
        // END CUSTOM:theme_list

        // Merge in any themes defined in Config/IgniteGen.php.
        $igConfig = config('IgniteGen');
        if (! empty($igConfig->themes) && is_array($igConfig->themes)) {
            $configIds = array_column($themes, 'id');
            foreach ($igConfig->themes as $id => $name) {
                if (! in_array($id, $configIds, true)) {
                    $themes[] = [
                        'id'          => $id,
                        'name'        => $name,
                        'description' => '',
                    ];
                }
            }
        }

        $current = ConfigStore::get('theme', 'default');

        return view('ignitegen/Views/pages/theme', [
            'title'   => 'Theme',
            'themes'  => $themes,
            'current' => $current,
        ]);
    }

    public function save(): \CodeIgniter\HTTP\RedirectResponse
    {
        $theme = $this->request->getPost('theme') ?? 'default';

        ConfigStore::set('theme', $theme);

        // BEGIN CUSTOM:theme_save_after
        // END CUSTOM:theme_save_after

        return redirect()
            ->to('/ignitegen/theme')
            ->with('success', 'Theme updated to "' . $theme . '".');
    }
}
