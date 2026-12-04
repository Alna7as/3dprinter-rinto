<?php

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\PortfolioController;
use App\Controllers\ReadyDesignController;
use App\Controllers\ServiceController;
use App\Controllers\AuthController;
use App\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Controllers\Customer\DesignUploadController as CustomerDesignUpload;
use App\Controllers\Customer\OrderController as CustomerOrder;
use App\Controllers\Admin\DashboardController as AdminDashboard;
use App\Controllers\Admin\OrderReviewController as AdminOrderReview;
use App\Controllers\SuperAdmin\DashboardController as SuperAdminDashboard;
use App\Controllers\SuperAdmin\MaterialController as SuperAdminMaterial;
use App\Controllers\SuperAdmin\InventoryController as SuperAdminInventory;
use App\Controllers\SuperAdmin\UserController as SuperAdminUser;
use App\Controllers\SuperAdmin\WebsiteCmsController as SuperAdminCms;
use App\Controllers\SuperAdmin\SettingsController as SuperAdminSettings;

// --- Public Routes ---
Router::get('/', [HomeController::class, 'index']);
Router::get('/portfolio', [PortfolioController::class, 'index']);
Router::get('/portfolio/{id}', [PortfolioController::class, 'show']);
Router::get('/designs', [ReadyDesignController::class, 'index']);
Router::get('/designs/{id}', [ReadyDesignController::class, 'show']);
Router::get('/services', [ServiceController::class, 'index']);
Router::get('/about', [ServiceController::class, 'about']);
Router::get('/contact', [ServiceController::class, 'contact']);
Router::post('/contact', [ServiceController::class, 'handleContact'], ['csrf']);

// --- Guest Auth Routes ---
Router::get('/login', [AuthController::class, 'showLogin'], ['guest']);
Router::post('/login', [AuthController::class, 'login'], ['guest', 'csrf']);
Router::get('/register', [AuthController::class, 'showRegister'], ['guest']);
Router::post('/register', [AuthController::class, 'register'], ['guest', 'csrf']);
Router::get('/logout', [AuthController::class, 'logout']);
Router::post('/logout', [AuthController::class, 'logout'], ['csrf']);

// --- Customer Portal Routes ---
Router::group(['prefix' => '/customer', 'middleware' => ['auth', 'role:CUSTOMER']], function () {
    Router::get('/dashboard', [CustomerDashboard::class, 'index']);
    Router::get('/profile', [CustomerDashboard::class, 'profile']);
    Router::post('/profile', [CustomerDashboard::class, 'updateProfile'], ['csrf']);

    // 3D Upload & Viewer & Calculations
    Router::get('/upload', [CustomerDesignUpload::class, 'showUpload']);
    Router::post('/upload', [CustomerDesignUpload::class, 'handleUpload'], ['csrf']);
    Router::post('/upload/ajax', [CustomerDesignUpload::class, 'handleUpload'], ['csrf']);
    Router::post('/calculate-price', [CustomerDesignUpload::class, 'calculatePrice']);
    Router::get('/models/{id}/stream', [CustomerDesignUpload::class, 'streamModel']);
    Router::get('/designs', [CustomerDesignUpload::class, 'myDesigns']);

    // Orders
    Router::get('/orders', [CustomerOrder::class, 'index']);
    Router::post('/orders', [CustomerOrder::class, 'store'], ['csrf']);
    Router::get('/orders/{id}', [CustomerOrder::class, 'show']);
    Router::post('/orders/{id}/cancel', [CustomerOrder::class, 'cancel'], ['csrf']);
});

// --- Admin Portal Routes ---
Router::group(['prefix' => '/admin', 'middleware' => ['auth', 'role:ADMIN']], function () {
    Router::get('/dashboard', [AdminDashboard::class, 'index']);
    Router::get('/orders', [AdminOrderReview::class, 'index']);
    Router::get('/orders/{id}', [AdminOrderReview::class, 'show']);
    Router::post('/orders/{id}/status', [AdminOrderReview::class, 'updateStatus'], ['csrf']);
    Router::get('/orders/{id}/download', [AdminOrderReview::class, 'downloadModel']);
});

// --- Super Admin Portal Routes ---
Router::group(['prefix' => '/super-admin', 'middleware' => ['auth', 'role:SUPER_ADMIN']], function () {
    Router::get('/dashboard', [SuperAdminDashboard::class, 'index']);

    // Materials
    Router::get('/materials', [SuperAdminMaterial::class, 'index']);
    Router::post('/materials', [SuperAdminMaterial::class, 'store'], ['csrf']);
    Router::post('/materials/{id}', [SuperAdminMaterial::class, 'update'], ['csrf']);
    Router::post('/materials/{id}/delete', [SuperAdminMaterial::class, 'delete'], ['csrf']);

    // Inventory & Stock logs
    Router::get('/inventory', [SuperAdminInventory::class, 'index']);
    Router::post('/inventory/adjust', [SuperAdminInventory::class, 'adjustStock'], ['csrf']);

    // Users & Admins
    Router::get('/users', [SuperAdminUser::class, 'index']);
    Router::post('/users/admins', [SuperAdminUser::class, 'storeAdmin'], ['csrf']);
    Router::post('/users/{id}/toggle', [SuperAdminUser::class, 'toggleStatus'], ['csrf']);

    // Website CMS
    Router::get('/cms/portfolio', [SuperAdminCms::class, 'portfolioIndex']);
    Router::post('/cms/portfolio', [SuperAdminCms::class, 'portfolioStore'], ['csrf']);
    Router::post('/cms/portfolio/{id}/delete', [SuperAdminCms::class, 'portfolioDelete'], ['csrf']);

    Router::get('/cms/ready-designs', [SuperAdminCms::class, 'readyDesignsIndex']);
    Router::post('/cms/ready-designs', [SuperAdminCms::class, 'readyDesignsStore'], ['csrf']);
    Router::post('/cms/ready-designs/{id}/delete', [SuperAdminCms::class, 'readyDesignsDelete'], ['csrf']);

    Router::get('/cms/services', [SuperAdminCms::class, 'servicesIndex']);
    Router::post('/cms/services', [SuperAdminCms::class, 'servicesStore'], ['csrf']);
    Router::post('/cms/services/{id}/delete', [SuperAdminCms::class, 'servicesDelete'], ['csrf']);

    // Settings
    Router::get('/settings', [SuperAdminSettings::class, 'index']);
    Router::post('/settings', [SuperAdminSettings::class, 'update'], ['csrf']);
});
