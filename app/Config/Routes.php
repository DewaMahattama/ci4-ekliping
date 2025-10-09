<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index'); 

#Klipings Controller
$routes->group('klipings', static function ($routes) {
    $routes->get('/', 'Klipings::index');                   
    $routes->get('create', 'Klipings::create');             
    $routes->post('store', 'Klipings::store');              
    $routes->get('preview/(:num)', 'Klipings::preview/$1'); 
    $routes->get('pdf/(:num)', 'Klipings::previewPdf/$1');  
    $routes->get('edit/(:num)', 'Klipings::edit/$1');       
    $routes->put('update/(:num)', 'Klipings::update/$1');  
    $routes->get('downloadJpg/(:num)', 'Klipings::downloadJpg/$1');
    $routes->post('bulkAction', 'Klipings::bulkAction');
    $routes->get('downloadAll', 'Klipings::downloadAll');
    $routes->get('filter', 'Klipings::filter');
});







