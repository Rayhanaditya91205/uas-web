<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'UserController::index');
$routes->get('location/(:num)', 'UserController::detail/$1');

// API Endpoints
$routes->get('api/puaskuliner', 'UserController::apiPuaskuliner');

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

// Temporary Fix Admin (Hapus setelah berhasil login)
$routes->get('fix-admin', 'AuthController::fixAdmin');

// External API Routes
$routes->get('external/weather', 'ExternalController::weather');

// Payment Routes (Public for Callback)
$routes->post('payment/callback', 'PaymentController::callback');

// User Protected Routes
$routes->group('', ['filter' => 'auth:user,admin'], function ($routes) {
    // ...
    $routes->get('payments', 'PaymentController::index');
    $routes->get('checkout', 'PaymentController::checkout');
    $routes->post('payment/process', 'PaymentController::process');
    $routes->post('payment/process-booking/(:segment)', 'PaymentController::processBooking/$1');
    $routes->get('payment/success', 'PaymentController::success');

    // Booking Routes
    $routes->get('bookings', 'BookingController::index');
    $routes->post('location/(:num)/book', 'BookingController::store/$1');
    $routes->get('checkout-booking/(:segment)', 'BookingController::checkout/$1');
    
    $routes->get('favorites', 'UserController::favorites');
    $routes->post('location/(:num)/review', 'UserController::addReview/$1');
    $routes->get('location/(:num)/favorite', 'UserController::toggleFavorite/$1');
    $routes->get('submit', 'UserController::submit');
    $routes->post('submit', 'UserController::storeSubmission');
    $routes->get('location/(:num)/close', 'UserController::requestClosure/$1');
    $routes->get('review/edit/(:num)', 'UserController::editReview/$1');
    $routes->post('review/update/(:num)', 'UserController::updateReview/$1');
});

// Admin Routes
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('users', 'AdminController::users');
    $routes->get('login-logs', 'AdminController::loginLogs');
    $routes->get('users/delete/(:num)', 'AdminController::deleteUser/$1');
    $routes->get('users/promote/(:num)', 'AdminController::promoteUser/$1');
    $routes->get('reviews/delete/(:num)', 'AdminController::deleteReview/$1');
    
    // Locations Management
    $routes->get('locations', 'AdminController::locations');
    $routes->get('locations/add', 'AdminController::addLocation');
    $routes->get('locations/edit/(:num)', 'AdminController::editLocation/$1');
    $routes->post('locations/save', 'AdminController::saveLocation');
    $routes->get('locations/delete/(:num)', 'AdminController::deleteLocation/$1');
});


