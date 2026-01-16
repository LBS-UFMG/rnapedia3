<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/documentation', 'Home::documentation');
$routes->get('/download', 'Home::download');
$routes->get('/explore', 'Home::explore');
$routes->get('/blast', 'Home::blast');

$routes->get('/entry/(:any)', 'Home::entry/$1');

$routes->get('/contatos/visualizar/(:num)', 'Contatos::visualizar/$1');

$routes->get('tools', 'Tools::index');
$routes->post('tools/analyze', 'Tools::analyze');

$routes->get('search', 'SearchController::index');
$routes->match(['get', 'post'], 'search/query', 'SearchController::query');

// ✅ Página de análise de contatos (usando contatos já calculados)
$routes->get('contacts/analysis/(:segment)', 'Contacts::analysis/$1');
