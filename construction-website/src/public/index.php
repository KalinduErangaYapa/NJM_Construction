<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\PageController;
use App\Controllers\ServiceController;
use App\Controllers\ProjectController;
use App\Controllers\QuoteController;
use App\Controllers\InvoiceController;

session_start();

$router = new Router();

// Public Routes
$router->get('/', [PageController::class, 'home']);
$router->get('/services', [ServiceController::class, 'index']);
$router->get('/portfolio', [ProjectController::class, 'index']);
$router->get('/portfolio/view', [ProjectController::class, 'publicView']);
$router->get('/contact', [PageController::class, 'contact']);
$router->post('/contact/submit', [QuoteController::class, 'submitRequest']);

// Auth
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// Admin Routes
$router->get('/admin', [AuthController::class, 'dashboard']);

// Admin Services
$router->get('/admin/services', [ServiceController::class, 'adminIndex']);
$router->post('/admin/services/store', [ServiceController::class, 'store']);
$router->get('/admin/services/edit', [ServiceController::class, 'edit']);
$router->post('/admin/services/update', [ServiceController::class, 'update']);
$router->get('/admin/services/delete', [ServiceController::class, 'delete']);

// Admin Projects
$router->get('/admin/projects', [ProjectController::class, 'adminIndex']);
$router->post('/admin/projects/store', [ProjectController::class, 'store']);
$router->get('/admin/projects/edit', [ProjectController::class, 'edit']);
$router->post('/admin/projects/update', [ProjectController::class, 'update']);
$router->get('/admin/projects/delete', [ProjectController::class, 'delete']);

// Admin Quotes
$router->get('/admin/quotes', [QuoteController::class, 'adminQuotes']);
$router->get('/admin/quotes/create', [QuoteController::class, 'create']);
$router->post('/admin/quotes/store', [QuoteController::class, 'store']);
$router->get('/admin/quotes/edit', [QuoteController::class, 'edit']);
$router->post('/admin/quotes/update', [QuoteController::class, 'update']);
$router->get('/admin/quotes/pdf', [QuoteController::class, 'pdf']);
$router->get('/admin/requests', [QuoteController::class, 'adminRequests']);
$router->get('/admin/requests/view', [QuoteController::class, 'viewRequest']);

// Admin Invoices
$router->get('/admin/invoices', [InvoiceController::class, 'index']);
$router->get('/admin/invoices/convert', [InvoiceController::class, 'convert']);
$router->get('/admin/invoices/edit', [InvoiceController::class, 'edit']);
$router->post('/admin/invoices/update', [InvoiceController::class, 'update']);
$router->get('/admin/invoices/pdf', [InvoiceController::class, 'pdf']);

$router->dispatch();
