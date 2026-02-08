<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 1. URL Root -> Login
$routes->get('/', 'AuthController::login');
$routes->post('/login', 'AuthController::attempt');
$routes->get('/logout', 'AuthController::logout');

// 2. DASHBOARD ADMIN (Gunakan filter 'admin')
// Jika user biasa akses /dashboard, akan dilempar ke /user/home oleh AdminFilter
$routes->get('/dashboard', 'Home::index', ['filter' => 'admin']);

// 3. ROUTE ITEM & KATEGORI (Gunakan filter 'admin')
// Hanya admin yang bisa akses /item/create, /item/edit, /item/delete
$routes->get('/item/create', 'ItemController::create', ['filter' => 'admin']);
$routes->post('/item/store', 'ItemController::store', ['filter' => 'admin']);
$routes->get('/item/edit/(:num)', 'ItemController::edit/$1', ['filter' => 'admin']);
$routes->post('/item/update/(:num)', 'ItemController::update/$1', ['filter' => 'admin']);
$routes->get('/item/delete/(:num)', 'ItemController::delete/$1', ['filter' => 'admin']);
$routes->get('/item/printBarcode/(:num)', 'ItemController::printBarcode/$1', ['filter' => 'admin']);

$routes->get('/category/create', 'CategoryController::create', ['filter' => 'admin']);
$routes->post('/category/store', 'CategoryController::store', ['filter' => 'admin']);

// 4. ROUTE ADMIN LOANS
$routes->get('/admin/loans', 'AdminLoanController::index', ['filter' => 'admin']);
$routes->post('/admin/loans/verify', 'AdminLoanController::verifyReturn', ['filter' => 'admin']);
$routes->get('/admin/loans/approve/(:num)', 'AdminLoanController::approve/$1', ['filter' => 'admin']);
$routes->get('/admin/loans/reject/(:num)', 'AdminLoanController::reject/$1', ['filter' => 'admin']);

// 5. ROUTE USER (Gunakan filter 'auth')
// Semua user (termasuk user biasa) bisa akses ini
$routes->get('/user/home', 'UserController::index', ['filter' => 'auth']);
$routes->post('/user/request', 'UserController::requestLoan', ['filter' => 'auth']);
$routes->get('/user/loans', 'UserLoanController::index', ['filter' => 'auth']);
$routes->get('/user/loans/return/(:num)', 'UserController::requestReturn/$1', ['filter' => 'auth']);
