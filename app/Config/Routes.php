<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('projeto/(:segment)', 'Home::project/$1', ['as' => 'project.show']);
$routes->get('curriculo', 'Home::resume', ['as' => 'resume']);
$routes->post('contato', 'Contact::send', ['as' => 'contact.send', 'filter' => 'csrf']);
