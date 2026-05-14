<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Bank;
use App\Http\Controllers\Client;
use App\Http\Controllers\Debtor;
use App\Http\Controllers\DashboardChartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'landing'])->name('home');
Route::get('/locale/{locale}', [HomeController::class, 'locale'])->name('locale.switch');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/account/pending', [HomeController::class, 'pending'])->name('account.pending');

    Route::prefix('kyc')->name('kyc.')->group(function () {
        Route::get('/', [KycController::class, 'show'])->name('show');
        Route::post('/', [KycController::class, 'store'])->name('store');
    });

    Route::middleware(['active'])->group(function () {

        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [ProfileController::class, 'show'])->name('show');
            Route::put('/', [ProfileController::class, 'update'])->name('update');
            Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
            Route::put('/preferences', [ProfileController::class, 'updatePreferences'])->name('preferences');
        });

        Route::prefix('charts')->name('charts.')->group(function () {
            Route::get('/volume', [DashboardChartController::class, 'volume'])->name('volume');
            Route::get('/status', [DashboardChartController::class, 'statusBreakdown'])->name('status');
            Route::get('/commissions', [DashboardChartController::class, 'commissions'])->name('commissions');
        });

        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [NotificationController::class, 'index'])->name('index');
            Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('readAll');
            Route::get('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
        });

        Route::prefix('messages')->name('messages.')->group(function () {
            Route::get('/', [MessageController::class, 'index'])->name('index');
            Route::get('/create', [MessageController::class, 'create'])->name('create');
            Route::post('/start', [MessageController::class, 'startThread'])->name('start');
            Route::get('/{thread}', [MessageController::class, 'show'])->name('show');
            Route::post('/{thread}', [MessageController::class, 'store'])->name('store');
        });

        Route::middleware(['account:admin'])->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

            Route::middleware('manage_users')->group(function () {
                Route::resource('users', Admin\UserController::class)->except(['show']);
                Route::post('users/{user}/block', [Admin\UserController::class, 'block'])->name('users.block');
                Route::post('users/{user}/unblock', [Admin\UserController::class, 'unblock'])->name('users.unblock');
            });

            Route::post('users/{user}/reset-any-password', [Admin\UserController::class, 'resetAnyUserPassword'])->name('users.resetAnyPassword');
            Route::post('users/{user}/impersonate', [Admin\UserController::class, 'impersonate'])->name('users.impersonate');
            Route::post('users/stop-impersonate', [Admin\UserController::class, 'stopImpersonate'])->name('users.stopImpersonate');

            Route::resource('clients', Admin\ClientController::class)->only(['index', 'show']);
            Route::post('clients/{client}/activate', [Admin\ClientController::class, 'activate'])->name('clients.activate');
            Route::post('clients/{client}/reject', [Admin\ClientController::class, 'reject'])->name('clients.reject');
            Route::post('clients/{client}/block', [Admin\ClientController::class, 'block'])->name('clients.block');

            Route::resource('banks', Admin\BankController::class)->except(['edit', 'update', 'destroy']);
            Route::resource('debtors', Admin\DebtorController::class)->except(['edit', 'update', 'destroy']);
            Route::post('debtors/{debtor}/quota', [Admin\DebtorController::class, 'adjustQuota'])->name('debtors.adjustQuota');

            Route::resource('invoices', Admin\InvoiceController::class)->only(['index', 'show']);

            Route::get('commissions', [Admin\CommissionController::class, 'index'])->name('commissions.index');
            Route::put('commissions/{commission}', [Admin\CommissionController::class, 'update'])->name('commissions.update');
            Route::get('commissions/overview', [Admin\CommissionController::class, 'overview'])->name('commissions.overview');

            Route::get('audit', [Admin\AuditController::class, 'index'])->name('audit.index');
            Route::get('audit/logins', [Admin\AuditController::class, 'logins'])->name('audit.logins');

            Route::get('settings', [Admin\SettingsController::class, 'index'])->name('settings.index');
            Route::put('settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
        });

        Route::middleware(['account:bank'])->prefix('bank')->name('bank.')->group(function () {
            Route::get('/', [Bank\DashboardController::class, 'index'])->name('dashboard');

            Route::middleware('manage_users')->group(function () {
                Route::resource('users', Bank\UserController::class)->except(['show']);
                Route::post('users/{user}/block', [Bank\UserController::class, 'block'])->name('users.block');
                Route::post('users/{user}/unblock', [Bank\UserController::class, 'unblock'])->name('users.unblock');
                Route::post('users/{user}/reset-password', [Bank\UserController::class, 'resetPassword'])->name('users.resetPassword');
            });

            Route::resource('invoices', Bank\InvoiceController::class)->only(['index', 'show']);
            Route::post('invoices/{invoice}/acquire', [Bank\InvoiceController::class, 'acquire'])->name('invoices.acquire');
            Route::post('invoices/{invoice}/send', [Bank\InvoiceController::class, 'sendToDebtor'])->name('invoices.send');
            Route::post('invoices/{invoice}/reject', [Bank\InvoiceController::class, 'reject'])->name('invoices.reject');
            Route::post('invoices/{invoice}/pay', [Bank\InvoiceController::class, 'pay'])->name('invoices.pay');
        });

        Route::middleware(['account:debtor'])->prefix('debtor')->name('debtor.')->group(function () {
            Route::get('/', [Debtor\DashboardController::class, 'index'])->name('dashboard');

            Route::middleware('manage_users')->group(function () {
                Route::resource('users', Debtor\UserController::class)->except(['show']);
                Route::post('users/{user}/block', [Debtor\UserController::class, 'block'])->name('users.block');
                Route::post('users/{user}/unblock', [Debtor\UserController::class, 'unblock'])->name('users.unblock');
                Route::post('users/{user}/reset-password', [Debtor\UserController::class, 'resetPassword'])->name('users.resetPassword');
            });

            Route::resource('invoices', Debtor\InvoiceController::class)->only(['index', 'show']);
            Route::post('invoices/{invoice}/validate', [Debtor\InvoiceController::class, 'validateInvoice'])->name('invoices.validate');
            Route::post('invoices/{invoice}/reject', [Debtor\InvoiceController::class, 'reject'])->name('invoices.reject');
            Route::get('quota', [Debtor\QuotaController::class, 'index'])->name('quota.index');
            Route::post('quota/request', [Debtor\QuotaController::class, 'requestIncrease'])->name('quota.request');
        });

        Route::middleware(['account:client'])->prefix('client')->name('client.')->group(function () {
            Route::get('/', [Client\DashboardController::class, 'index'])->name('dashboard');

            Route::middleware('manage_users')->group(function () {
                Route::resource('users', Client\UserController::class)->except(['show']);
                Route::post('users/{user}/block', [Client\UserController::class, 'block'])->name('users.block');
                Route::post('users/{user}/unblock', [Client\UserController::class, 'unblock'])->name('users.unblock');
                Route::post('users/{user}/reset-password', [Client\UserController::class, 'resetPassword'])->name('users.resetPassword');
            });

            Route::resource('invoices', Client\InvoiceController::class);
            Route::post('invoices/{invoice}/submit', [Client\InvoiceController::class, 'submit'])->name('invoices.submit');
            Route::post('invoices/{invoice}/cancel', [Client\InvoiceController::class, 'cancel'])->name('invoices.cancel');
        });
    });
});
