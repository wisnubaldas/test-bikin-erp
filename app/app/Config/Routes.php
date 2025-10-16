<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('DashboardController');
$routes->setDefaultMethod('index');
$routes->setAutoRoute(false);
$routes->setTranslateURIDashes(false);
$routes->set404Override();

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attempt');
$routes->get('/logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index', ['as' => 'dashboard']);
    $routes->get('/dashboard', 'DashboardController::index');

    // Master Data - Items
    $routes->group('items', ['filter' => 'auth:admin,manager'], static function (RouteCollection $routes) {
        $routes->get('/', 'ItemsController::index');
        $routes->get('(:num)', 'ItemsController::show/$1');
        $routes->post('/', 'ItemsController::store');
        $routes->post('(:num)', 'ItemsController::update/$1');
        $routes->post('(:num)/delete', 'ItemsController::delete/$1');
    });

    // Master Data - Warehouses
    $routes->group('warehouses', ['filter' => 'auth:admin,manager'], static function (RouteCollection $routes) {
        $routes->get('/', 'WarehousesController::index');
        $routes->post('/', 'WarehousesController::store');
        $routes->post('(:num)', 'WarehousesController::update/$1');
        $routes->post('(:num)/delete', 'WarehousesController::delete/$1');
    });

    // Master Data - Suppliers
    $routes->group('suppliers', ['filter' => 'auth:admin,manager'], static function (RouteCollection $routes) {
        $routes->get('/', 'SuppliersController::index');
        $routes->post('/', 'SuppliersController::store');
        $routes->post('(:num)', 'SuppliersController::update/$1');
        $routes->post('(:num)/delete', 'SuppliersController::delete/$1');
    });

    // Master Data - Customers
    $routes->group('customers', ['filter' => 'auth:admin,manager'], static function (RouteCollection $routes) {
        $routes->get('/', 'CustomersController::index');
        $routes->post('/', 'CustomersController::store');
        $routes->post('(:num)', 'CustomersController::update/$1');
        $routes->post('(:num)/delete', 'CustomersController::delete/$1');
    });

    // Purchase Orders
    $routes->group('purchase-orders', static function (RouteCollection $routes) {
        $routes->get('/', 'PurchaseOrdersController::index');
        $routes->get('create', 'PurchaseOrdersController::create');
        $routes->post('/', 'PurchaseOrdersController::store');
        $routes->get('(:num)', 'PurchaseOrdersController::show/$1');
        $routes->post('(:num)/approve', 'PurchaseOrdersController::approve/$1');
        $routes->post('(:num)/reject', 'PurchaseOrdersController::reject/$1');
        $routes->get('(:num)/items', 'PurchaseOrdersController::items/$1');
    });

    // Goods Receipts
    $routes->group('goods-receipts', static function (RouteCollection $routes) {
        $routes->get('/', 'GoodsReceiptsController::index');
        $routes->get('create', 'GoodsReceiptsController::create');
        $routes->post('/', 'GoodsReceiptsController::store');
        $routes->get('(:num)', 'GoodsReceiptsController::show/$1');
        $routes->post('(:num)/approve', 'GoodsReceiptsController::approve/$1');
        $routes->post('(:num)/reject', 'GoodsReceiptsController::reject/$1');
    });

    // Sales Orders
    $routes->group('sales-orders', static function (RouteCollection $routes) {
        $routes->get('/', 'SalesOrdersController::index');
        $routes->get('create', 'SalesOrdersController::create');
        $routes->post('/', 'SalesOrdersController::store');
        $routes->get('(:num)', 'SalesOrdersController::show/$1');
        $routes->post('(:num)/approve', 'SalesOrdersController::approve/$1');
        $routes->post('(:num)/reject', 'SalesOrdersController::reject/$1');
        $routes->get('(:num)/items', 'SalesOrdersController::items/$1');
    });

    // Deliveries
    $routes->group('deliveries', static function (RouteCollection $routes) {
        $routes->get('/', 'DeliveriesController::index');
        $routes->get('create', 'DeliveriesController::create');
        $routes->post('/', 'DeliveriesController::store');
        $routes->get('(:num)', 'DeliveriesController::show/$1');
        $routes->post('(:num)/approve', 'DeliveriesController::approve/$1');
        $routes->post('(:num)/reject', 'DeliveriesController::reject/$1');
    });

    // Transaction routes will be registered in the next steps.
});
