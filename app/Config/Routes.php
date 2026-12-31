<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------
// Application routes
// Add your application routes here.
// --------------------------------------------------------------------

$routes->get('/', 'Home::index');

// --------------------------------------------------------------------
// IgniteGen web UI routes
// Protected by the IgniteGenAuth filter defined in ignitegen/Config/Routes.php.
// --------------------------------------------------------------------
// These are auto-loaded by IgniteGen's service provider.
