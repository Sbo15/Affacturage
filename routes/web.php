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

        Route::prefix('messages')->name('messages.')->middleware('permission:messages.view')->group(function () {
            Route::get('/', [MessageController::class, 'index'])->name('index');
            Route::get('/create', [MessageController::class, 'create'])->name('create');
            Route::post('/start', [MessageController::class, 'startThread'])->middleware('permission:messages.send')->name('start');
            Route::get('/{thread}', [MessageController::class, 'show'])->name('show');
            Route::post('/{thread}', [MessageController::class, 'store'])->middleware('permission:messages.send')->name('store');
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

            Route::middleware('permission:clients.view')->group(function () {
                Route::resource('clients', Admin\ClientController::class)->only(['index', 'show']);
                Route::post('clients/{client}/activate', [Admin\ClientController::class, 'activate'])->middleware('permission:clients.validate')->name('clients.activate');
                Route::post('clients/{client}/reject', [Admin\ClientController::class, 'reject'])->middleware('permission:clients.validate')->name('clients.reject');
                Route::post('clients/{client}/block', [Admin\ClientController::class, 'block'])->middleware('permission:clients.block')->name('clients.block');
            });

            Route::middleware('permission:banks.view')->group(function () {
                Route::resource('banks', Admin\BankController::class)->except(['edit', 'update', 'destroy']);
            });

            Route::middleware('permission:debtors.view')->group(function () {
                Route::resource('debtors', Admin\DebtorController::class)->except(['edit', 'update', 'destroy']);
                Route::post('debtors/{debtor}/quota', [Admin\DebtorController::class, 'adjustQuota'])->middleware('permission:quotas.adjust')->name('debtors.adjustQuota');
            });

            Route::middleware('permission:invoices.view')->group(function () {
                Route::resource('invoices', Admin\InvoiceController::class)->only(['index', 'show']);
            });

            Route::middleware('permission:commissions.view')->group(function () {
                Route::get('commissions', [Admin\CommissionController::class, 'index'])->name('commissions.index');
                Route::put('commissions/{commission}', [Admin\CommissionController::class, 'update'])->middleware('permission:commissions.update')->name('commissions.update');
                Route::get('commissions/overview', [Admin\CommissionController::class, 'overview'])->name('commissions.overview');
            });

            Route::middleware('permission:audit.view')->group(function () {
                Route::get('audit', [Admin\AuditController::class, 'index'])->name('audit.index');
                Route::get('audit/logins', [Admin\AuditController::class, 'logins'])->name('audit.logins');
            });

            Route::middleware('permission:settings.view')->group(function () {
                Route::get('settings', [Admin\SettingsController::class, 'index'])->name('settings.index');
                Route::put('settings', [Admin\SettingsController::class, 'update'])->middleware('permission:settings.update')->name('settings.update');
            });
        });

        Route::middleware(['account:bank'])->prefix('bank')->name('bank.')->group(function () {
            Route::get('/', [Bank\DashboardController::class, 'index'])->name('dashboard');

            Route::middleware('manage_users')->group(function () {
                Route::resource('users', Bank\UserController::class)->except(['show']);
                Route::post('users/{user}/block', [Bank\UserController::class, 'block'])->name('users.block');
                Route::post('users/{user}/unblock', [Bank\UserController::class, 'unblock'])->name('users.unblock');
                Route::post('users/{user}/reset-password', [Bank\UserController::class, 'resetPassword'])->name('users.resetPassword');
            });

            Route::middleware('permission:invoices.view')->group(function () {
                Route::resource('invoices', Bank\InvoiceController::class)->only(['index', 'show']);
                Route::post('invoices/{invoice}/acquire', [Bank\InvoiceController::class, 'acquire'])->middleware('permission:invoices.acquire')->name('invoices.acquire');
                Route::post('invoices/{invoice}/send', [Bank\InvoiceController::class, 'sendToDebtor'])->middleware('permission:invoices.send_to_debtor')->name('invoices.send');
                Route::post('invoices/{invoice}/reject', [Bank\InvoiceController::class, 'reject'])->middleware('permission:invoices.reject')->name('invoices.reject');
                Route::post('invoices/{invoice}/pay', [Bank\InvoiceController::class, 'pay'])->middleware('permission:invoices.pay')->name('invoices.pay');
            });
        });

        Route::middleware(['account:debtor'])->prefix('debtor')->name('debtor.')->group(function () {
            Route::get('/', [Debtor\DashboardController::class, 'index'])->name('dashboard');

            Route::middleware('manage_users')->group(function () {
                Route::resource('users', Debtor\UserController::class)->except(['show']);
                Route::post('users/{user}/block', [Debtor\UserController::class, 'block'])->name('users.block');
                Route::post('users/{user}/unblock', [Debtor\UserController::class, 'unblock'])->name('users.unblock');
                Route::post('users/{user}/reset-password', [Debtor\UserController::class, 'resetPassword'])->name('users.resetPassword');
            });

            Route::middleware('permission:invoices.view')->group(function () {
                Route::resource('invoices', Debtor\InvoiceController::class)->only(['index', 'show']);
                Route::post('invoices/{invoice}/validate', [Debtor\InvoiceController::class, 'validateInvoice'])->middleware('permission:invoices.validate')->name('invoices.validate');
                Route::post('invoices/{invoice}/reject', [Debtor\InvoiceController::class, 'reject'])->middleware('permission:invoices.reject')->name('invoices.reject');
            });

            Route::middleware('permission:quotas.view')->group(function () {
                Route::get('quota', [Debtor\QuotaController::class, 'index'])->name('quota.index');
                Route::post('quota/request', [Debtor\QuotaController::class, 'requestIncrease'])->middleware('permission:quotas.request_increase')->name('quota.request');
            });
        });

        Route::middleware(['account:client'])->prefix('client')->name('client.')->group(function () {
            Route::get('/', [Client\DashboardController::class, 'index'])->name('dashboard');

            Route::middleware('manage_users')->group(function () {
                Route::resource('users', Client\UserController::class)->except(['show']);
                Route::post('users/{user}/block', [Client\UserController::class, 'block'])->name('users.block');
                Route::post('users/{user}/unblock', [Client\UserController::class, 'unblock'])->name('users.unblock');
                Route::post('users/{user}/reset-password', [Client\UserController::class, 'resetPassword'])->name('users.resetPassword');
            });

            Route::middleware('permission:invoices.view')->group(function () {
                Route::get('invoices', [Client\InvoiceController::class, 'index'])->name('invoices.index');

                Route::middleware('permission:invoices.create')->group(function () {
                    Route::get('invoices/create', [Client\InvoiceController::class, 'create'])->name('invoices.create');
                    Route::post('invoices', [Client\InvoiceController::class, 'store'])->name('invoices.store');
                });

                Route::middleware('permission:invoices.update')->group(function () {
                    Route::get('invoices/{invoice}/edit', [Client\InvoiceController::class, 'edit'])->name('invoices.edit');
                    Route::put('invoices/{invoice}', [Client\InvoiceController::class, 'update'])->name('invoices.update');
                    Route::patch('invoices/{invoice}', [Client\InvoiceController::class, 'update']);
                });

                Route::delete('invoices/{invoice}', [Client\InvoiceController::class, 'destroy'])->middleware('permission:invoices.delete')->name('invoices.destroy');
                Route::post('invoices/{invoice}/submit', [Client\InvoiceController::class, 'submit'])->middleware('permission:invoices.submit')->name('invoices.submit');
                Route::post('invoices/{invoice}/cancel', [Client\InvoiceController::class, 'cancel'])->middleware('permission:invoices.cancel')->name('invoices.cancel');

                Route::get('invoices/{invoice}', [Client\InvoiceController::class, 'show'])->name('invoices.show');
            });
        });
    });
});
