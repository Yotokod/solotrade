<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\TemplateController;
use App\Http\Controllers\Api\WebhookController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ImportController;
use App\Http\Controllers\Api\ExportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    
    // Public routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);
    
    // Tenant registration
    Route::post('/tenants/register', [TenantController::class, 'register']);
    
    // Protected routes
    Route::middleware(['auth:sanctum'])->group(function () {
        
        // Auth
        Route::get('/auth/user', [AuthController::class, 'user']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/refresh', [AuthController::class, 'refresh']);
        Route::post('/auth/2fa/enable', [AuthController::class, 'enable2FA']);
        Route::post('/auth/2fa/verify', [AuthController::class, 'verify2FA']);
        Route::post('/auth/2fa/disable', [AuthController::class, 'disable2FA']);
        
        // Dashboard
        Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
        Route::get('/dashboard/recent-orders', [DashboardController::class, 'recentOrders']);
        Route::get('/dashboard/low-stock', [DashboardController::class, 'lowStock']);
        Route::get('/dashboard/revenue', [DashboardController::class, 'revenue']);
        
        // Products
        Route::apiResource('products', ProductController::class);
        Route::post('/products/{product}/images', [ProductController::class, 'uploadImages']);
        Route::delete('/products/{product}/images/{image}', [ProductController::class, 'deleteImage']);
        Route::post('/products/{product}/variants', [ProductController::class, 'addVariant']);
        Route::put('/products/{product}/variants/{variant}', [ProductController::class, 'updateVariant']);
        Route::delete('/products/{product}/variants/{variant}', [ProductController::class, 'deleteVariant']);
        Route::get('/products/{product}/stock-history', [ProductController::class, 'stockHistory']);
        
        // Categories
        Route::apiResource('categories', CategoryController::class);
        
        // Brands
        Route::apiResource('brands', BrandController::class);
        
        // Warehouses
        Route::apiResource('warehouses', WarehouseController::class);
        Route::get('/warehouses/{warehouse}/locations', [WarehouseController::class, 'locations']);
        Route::post('/warehouses/{warehouse}/locations', [WarehouseController::class, 'createLocation']);
        Route::put('/warehouses/{warehouse}/locations/{location}', [WarehouseController::class, 'updateLocation']);
        Route::delete('/warehouses/{warehouse}/locations/{location}', [WarehouseController::class, 'deleteLocation']);
        
        // Stock Management
        Route::get('/stock/levels', [StockController::class, 'levels']);
        Route::get('/stock/movements', [StockController::class, 'movements']);
        Route::post('/stock/adjust', [StockController::class, 'adjust']);
        Route::post('/stock/transfer', [StockController::class, 'transfer']);
        Route::post('/stock/reserve', [StockController::class, 'reserve']);
        Route::post('/stock/release', [StockController::class, 'release']);
        Route::get('/stock/alerts', [StockController::class, 'alerts']);
        Route::get('/stock/batches', [StockController::class, 'batches']);
        Route::post('/stock/batches', [StockController::class, 'createBatch']);
        
        // Orders
        Route::apiResource('orders', OrderController::class);
        Route::post('/orders/{order}/confirm', [OrderController::class, 'confirm']);
        Route::post('/orders/{order}/prepare', [OrderController::class, 'prepare']);
        Route::post('/orders/{order}/ship', [OrderController::class, 'ship']);
        Route::post('/orders/{order}/deliver', [OrderController::class, 'deliver']);
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);
        Route::post('/orders/{order}/refund', [OrderController::class, 'refund']);
        Route::get('/orders/{order}/tracking', [OrderController::class, 'tracking']);
        Route::post('/orders/{order}/items', [OrderController::class, 'addItem']);
        Route::delete('/orders/{order}/items/{item}', [OrderController::class, 'removeItem']);
        
        // Invoices
        Route::apiResource('invoices', InvoiceController::class);
        Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'download']);
        Route::post('/invoices/{invoice}/send', [InvoiceController::class, 'send']);
        Route::post('/invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid']);
        
        // Payments
        Route::apiResource('payments', PaymentController::class);
        Route::post('/payments/stripe/intent', [PaymentController::class, 'createStripeIntent']);
        Route::post('/payments/stripe/confirm', [PaymentController::class, 'confirmStripePayment']);
        Route::post('/payments/paystack/initialize', [PaymentController::class, 'initializePaystack']);
        Route::post('/payments/paystack/verify', [PaymentController::class, 'verifyPaystack']);
        
        // Transactions
        Route::apiResource('transactions', TransactionController::class);
        Route::get('/transactions/summary', [TransactionController::class, 'summary']);
        Route::get('/transactions/cashflow', [TransactionController::class, 'cashflow']);
        
        // Templates (Super Admin)
        Route::middleware(['role:super-admin'])->group(function () {
            Route::apiResource('templates', TemplateController::class);
            Route::post('/templates/{template}/preview', [TemplateController::class, 'preview']);
            Route::post('/templates/{template}/activate', [TemplateController::class, 'activate']);
            Route::post('/templates/{template}/deactivate', [TemplateController::class, 'deactivate']);
        });
        
        // Tenant Templates
        Route::get('/tenant-templates', [TemplateController::class, 'tenantTemplates']);
        Route::post('/tenant-templates/{template}/activate', [TemplateController::class, 'activateTenantTemplate']);
        Route::put('/tenant-templates/{template}/customize', [TemplateController::class, 'customize']);
        
        // Webhooks
        Route::apiResource('webhooks', WebhookController::class);
        Route::post('/webhooks/{webhook}/test', [WebhookController::class, 'test']);
        Route::get('/webhooks/{webhook}/logs', [WebhookController::class, 'logs']);
        
        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
        Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy']);
        
        // Settings
        Route::get('/settings', [SettingController::class, 'index']);
        Route::put('/settings', [SettingController::class, 'update']);
        Route::get('/settings/{group}', [SettingController::class, 'group']);
        
        // Import / Export
        Route::post('/import/{type}', [ImportController::class, 'import']);
        Route::get('/import/{import}/status', [ImportController::class, 'status']);
        Route::get('/import/history', [ImportController::class, 'history']);
        
        Route::post('/export/{type}', [ExportController::class, 'export']);
        Route::get('/export/{export}/download', [ExportController::class, 'download']);
        Route::get('/export/history', [ExportController::class, 'history']);
    });
    
    // Webhook receivers (public endpoints with verification)
    Route::post('/webhooks/stripe', [PaymentController::class, 'stripeWebhook']);
    Route::post('/webhooks/paystack', [PaymentController::class, 'paystackWebhook']);
});
