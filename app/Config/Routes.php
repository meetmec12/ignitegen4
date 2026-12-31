<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------
// Application routes
// --------------------------------------------------------------------

$routes->get('/', 'Home::index');

// --------------------------------------------------------------------
// IgniteGen web UI routes
// Registered by the IgniteGen module; all UI routes are protected by
// the ignitegen_auth filter (see ignitegen/Filters/AuthFilter.php).
// --------------------------------------------------------------------

require ROOTPATH . 'ignitegen/Config/Routes.php';
