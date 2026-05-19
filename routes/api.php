<?php

// API Routes
// All routes for the HarvestLink API

use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

$dispatcher = simpleDispatcher(function(RouteCollector $r) {
    // ─── Health Check ───────────────────────────────
    $r->get('/api/health', 'App\Http\Controllers\HealthController@check');

    // ─── Authentication Routes ──────────────────────
    $r->post('/api/auth/send-otp', 'App\Http\Controllers\AuthController@sendOtp');
    $r->post('/api/auth/verify-otp', 'App\Http\Controllers\AuthController@verifyOtp');
    $r->post('/api/auth/register', 'App\Http\Controllers\AuthController@register');
    $r->post('/api/auth/login', 'App\Http\Controllers\AuthController@login');
    $r->post('/api/auth/refresh-token', 'App\Http\Controllers\AuthController@refreshToken');
    $r->post('/api/auth/logout', 'App\Http\Controllers\AuthController@logout');

    // ─── Farmer Routes ──────────────────────────────
    $r->get('/api/farmer/profile/{farmerId}', 'App\Http\Controllers\FarmerController@getProfile');
    $r->put('/api/farmer/profile', 'App\Http\Controllers\FarmerController@updateProfile');
    $r->get('/api/farmer/products', 'App\Http\Controllers\FarmerController@getProducts');
    $r->post('/api/farmer/products', 'App\Http\Controllers\FarmerController@createProduct');
    $r->put('/api/farmer/products/{productId}', 'App\Http\Controllers\FarmerController@updateProduct');
    $r->delete('/api/farmer/products/{productId}', 'App\Http\Controllers\FarmerController@deleteProduct');
    $r->get('/api/farmer/orders', 'App\Http\Controllers\FarmerController@getOrders');
    $r->get('/api/farmer/reviews', 'App\Http\Controllers\FarmerController@getReviews');
    $r->get('/api/farmer/analytics', 'App\Http\Controllers\FarmerController@getAnalytics');

    // ─── Customer Routes ────────────────────────────
    $r->get('/api/customer/profile', 'App\Http\Controllers\CustomerController@getProfile');
    $r->put('/api/customer/profile', 'App\Http\Controllers\CustomerController@updateProfile');
    $r->get('/api/customer/products', 'App\Http\Controllers\CustomerController@getProducts');
    $r->get('/api/customer/products/{productId}', 'App\Http\Controllers\CustomerController@getProductDetail');
    $r->get('/api/customer/orders', 'App\Http\Controllers\CustomerController@getOrders');
    $r->post('/api/customer/orders', 'App\Http\Controllers\CustomerController@createOrder');
    $r->get('/api/customer/orders/{orderId}', 'App\Http\Controllers\CustomerController@getOrderDetail');
    $r->put('/api/customer/orders/{orderId}', 'App\Http\Controllers\CustomerController@updateOrder');

    // ─── Payment Routes ─────────────────────────────
    $r->post('/api/payments/create-order', 'App\Http\Controllers\PaymentController@createOrder');
    $r->post('/api/payments/verify', 'App\Http\Controllers\PaymentController@verifyPayment');
    $r->get('/api/payments/status/{paymentId}', 'App\Http\Controllers\PaymentController@getPaymentStatus');

    // ─── Review Routes ──────────────────────────────
    $r->post('/api/reviews', 'App\Http\Controllers\ReviewController@createReview');
    $r->get('/api/reviews/farmer/{farmerId}', 'App\Http\Controllers\ReviewController@getFarmerReviews');
    $r->put('/api/reviews/{reviewId}', 'App\Http\Controllers\ReviewController@updateReview');
    $r->delete('/api/reviews/{reviewId}', 'App\Http\Controllers\ReviewController@deleteReview');

    // ─── Search & Browse ────────────────────────────
    $r->get('/api/products/search', 'App\Http\Controllers\ProductController@search');
    $r->get('/api/products/category/{category}', 'App\Http\Controllers\ProductController@getByCategory');
    $r->get('/api/farmers/search', 'App\Http\Controllers\FarmerController@search');
});

return $dispatcher;
