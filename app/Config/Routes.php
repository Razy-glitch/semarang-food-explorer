<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/place/create', 'PlaceController::create', ['filter' => 'auth']); // form tambah tempat

$routes->post('/place/store', 'PlaceController::store', ['filter' => 'auth']); // simpan tempat baru

$routes->get('/place/edit/(:num)', 'PlaceController::edit/$1'); // form edit tempat

$routes->post('/place/update/(:num)', 'PlaceController::update/$1'); // update data tempat

$routes->get('/place/delete/(:num)', 'PlaceController::delete/$1'); // hapus tempat

$routes->get('/login', 'AuthController::login'); // halaman login

$routes->post('/process-login', 'AuthController::processLogin'); // proses login

$routes->get('/logout', 'AuthController::logout'); // logout & destroy session

$routes->get('/place/approve/(:num)', 'PlaceController::approve/$1', ['filter' => 'auth']); // approve tempat (admin)

$routes->get('/pending-places', 'PlaceController::pending', ['filter' => 'auth']); // list tempat pending (admin)

$routes->get('/place/detail/(:num)', 'PlaceController::detail/$1');

$routes->post('/review/store/(:num)', 'PlaceController::review/$1');

$routes->post('/place/review/(:num)', 'PlaceController::review/$1', ['filter' => 'auth']); // kirim review tempat

$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']); // dashboard admin

$routes->get('/about', 'PlaceController::about');

$routes->get('api/places', 'ApiController::places');