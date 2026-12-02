<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Customer Portal
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// Authentication & Password Reset
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('auth/forgot-password', 'AuthController::processForgotPassword');
$routes->get('reset-password/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('auth/reset-password/(:segment)', 'AuthController::processResetPassword/$1');
$routes->post('logout', 'AuthController::logout');

// Customer Authenticated Area
$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'CustomerController::index');
    $routes->get('profile', 'CustomerController::profile');
    $routes->post('profile', 'CustomerController::updateProfile');
    $routes->post('profile/password', 'CustomerController::changePassword');

    $routes->get('bookings', 'BookingController::index');
    $routes->get('bookings/create/(:segment)', 'BookingController::create/$1');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');

    $routes->post('payments', 'PaymentController::store');
    $routes->post('payments/(:segment)/simulate', 'PaymentController::simulatePay/$1');

    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::pdf/$1');
    $routes->get('tickets/(:segment)', 'ETicketController::show/$1');
});

// Management Portal — Admin & Event Organizer
$routes->group('admin', ['filter' => ['auth', 'role:super_admin,event_organizer']], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::admin');

    // Events CRUD
    $routes->get('events', 'EventController::adminIndex');
    $routes->get('events/create', 'EventController::create');
    $routes->post('events', 'EventController::store');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->post('events/(:num)/update', 'EventController::update/$1');
    $routes->put('events/(:num)', 'EventController::update/$1');
    $routes->post('events/(:num)/delete', 'EventController::delete/$1');
    $routes->delete('events/(:num)', 'EventController::delete/$1');

    // Ticket Categories CRUD
    $routes->get('tickets', 'TicketController::index');
    $routes->get('events/(:num)/tickets', 'TicketController::byEvent/$1');
    $routes->post('tickets', 'TicketController::store');
    $routes->post('tickets/(:num)/update', 'TicketController::update/$1');
    $routes->post('tickets/(:num)/delete', 'TicketController::delete/$1');

    // Bookings, Payments, E-Tickets, Reports
    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('payments', 'PaymentController::index');
    $routes->post('payments/(:num)/verify', 'PaymentController::verify/$1');
    $routes->get('tickets-issued', 'ETicketController::adminIndex');

    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/export/pdf', 'ReportController::exportPdf');
    $routes->get('reports/export/excel', 'ReportController::exportExcel');
});

// Management Portal — Super Admin Only (Users & Event Categories)
$routes->group('admin', ['filter' => ['auth', 'role:super_admin']], static function ($routes) {
    $routes->get('users', 'UserController::index');
    $routes->post('users', 'UserController::store');
    $routes->post('users/(:num)/update', 'UserController::update/$1');
    $routes->post('users/(:num)/toggle', 'UserController::toggleStatus/$1');
    $routes->post('users/(:num)/delete', 'UserController::delete/$1');

    $routes->get('categories', 'CategoryController::index');
    $routes->post('categories', 'CategoryController::store');
    $routes->post('categories/(:num)/update', 'CategoryController::update/$1');
    $routes->post('categories/(:num)/delete', 'CategoryController::delete/$1');
});

// Management Portal — Check-in & Settings (Admin, Event Organizer, Ticket Officer)
$routes->group('admin', ['filter' => ['auth', 'role:super_admin,event_organizer,ticket_officer']], static function ($routes) {
    $routes->get('checkin', 'ValidationController::index');
    $routes->post('checkin/validate', 'ValidationController::scan');
    $routes->get('settings', 'DashboardController::settings');
});

// Payment Gateway Webhook (CSRF-exempt; HMAC-SHA256 verified inside PaymentService)
$routes->post('webhooks/payment', 'PaymentController::webhook');
