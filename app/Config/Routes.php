<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// ─── Public Routes ─────────────────────────────────────────────────────────
$routes->get('/', 'AuthController::index');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::doLogin');
$routes->get('/logout', 'AuthController::logout');

// ─── Protected Routes (requires login) ─────────────────────────────────────
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // Dashboard
    $routes->get('/dashboard', 'DashboardController::index');

    // Profile (all logged-in users)
    $routes->get('/profile', 'ProfileController::index');
    $routes->get('/profile/edit', 'ProfileController::edit');
    $routes->post('/profile/update', 'ProfileController::update');

    // ─── Admin-Only Routes ──────────────────────────────────────────────────
    $routes->group('', ['filter' => 'auth:admin'], function ($routes) {

        // Departments
        $routes->get('/departments', 'DepartmentController::index');
        $routes->get('/departments/create', 'DepartmentController::create');
        $routes->post('/departments/store', 'DepartmentController::store');
        $routes->get('/departments/edit/(:num)', 'DepartmentController::edit/$1');
        $routes->post('/departments/update/(:num)', 'DepartmentController::update/$1');
        $routes->get('/departments/delete/(:num)', 'DepartmentController::delete/$1');

        // Positions
        $routes->get('/positions', 'PositionController::index');
        $routes->get('/positions/create', 'PositionController::create');
        $routes->post('/positions/store', 'PositionController::store');
        $routes->get('/positions/edit/(:num)', 'PositionController::edit/$1');
        $routes->post('/positions/update/(:num)', 'PositionController::update/$1');
        $routes->get('/positions/delete/(:num)', 'PositionController::delete/$1');

        // Employees
        $routes->get('/employees', 'EmployeeController::index');
        $routes->get('/employees/(:num)', 'EmployeeController::show/$1');
        $routes->get('/employees/create', 'EmployeeController::create');
        $routes->post('/employees/store', 'EmployeeController::store');
        $routes->get('/employees/edit/(:num)', 'EmployeeController::edit/$1');
        $routes->post('/employees/update/(:num)', 'EmployeeController::update/$1');
        $routes->get('/employees/delete/(:num)', 'EmployeeController::delete/$1');
    });
});

// ─── REST API Routes ────────────────────────────────────────────────────────
$routes->group('api', function ($routes) {
    $routes->get('employees',          'Api\EmployeeApiController::index');
    $routes->get('employees/(:num)',   'Api\EmployeeApiController::show/$1');
    $routes->post('employees',         'Api\EmployeeApiController::create');
    $routes->put('employees/(:num)',   'Api\EmployeeApiController::update/$1');
    $routes->delete('employees/(:num)','Api\EmployeeApiController::delete/$1');
});
