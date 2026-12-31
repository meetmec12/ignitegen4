<?php

/**
 * IgniteGen web UI routes.
 * Auto-loaded by CodeIgniter's route discovery.
 * All routes are protected by the ignitegen_auth filter.
 */

$routes->group('ignitegen', ['filter' => 'ignitegen_auth'], static function ($routes) {

    // Dashboard
    $routes->get('/',          'IgniteGen\Controllers\Dashboard::index');
    $routes->get('dashboard',  'IgniteGen\Controllers\Dashboard::index');

    // Project / database connection
    $routes->get ('project',        'IgniteGen\Controllers\Project::index');
    $routes->post('project/save',   'IgniteGen\Controllers\Project::save');
    $routes->post('project/test',   'IgniteGen\Controllers\Project::testConnection');

    // Table & field configuration
    $routes->get ('tables',               'IgniteGen\Controllers\Tables::index');
    $routes->get ('tables/(:segment)',    'IgniteGen\Controllers\Tables::configure/$1');
    $routes->post('tables/(:segment)',    'IgniteGen\Controllers\Tables::save/$1');

    // Code generation
    $routes->get ('generate',             'IgniteGen\Controllers\Generator::index');
    $routes->post('generate/run',         'IgniteGen\Controllers\Generator::run');
    $routes->get ('generate/preview',     'IgniteGen\Controllers\Generator::preview');

    // Theme selector
    $routes->get ('theme',         'IgniteGen\Controllers\Theme::index');
    $routes->post('theme/save',    'IgniteGen\Controllers\Theme::save');

    // Custom pages
    $routes->get ('pages',              'IgniteGen\Controllers\Pages::index');
    $routes->get ('pages/create',       'IgniteGen\Controllers\Pages::create');
    $routes->post('pages/store',        'IgniteGen\Controllers\Pages::store');
    $routes->get ('pages/edit/(:num)',  'IgniteGen\Controllers\Pages::edit/$1');
    $routes->post('pages/update/(:num)','IgniteGen\Controllers\Pages::update/$1');
    $routes->post('pages/delete/(:num)','IgniteGen\Controllers\Pages::delete/$1');
});
