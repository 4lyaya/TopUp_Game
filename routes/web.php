<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\GameController as AdminGame;
use App\Http\Controllers\Admin\TopupController as AdminTopup;
use App\Http\Controllers\Admin\PaymentMethodController as AdminPaymentMethod;
use App\Http\Controllers\Admin\TransactionController as AdminTransaction;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\TopupController as UserTopup;
use App\Http\Controllers\User\TransactionController as UserTransaction;

// =====================
// Redirect root
// =====================
Route::get('/', function () {
    return view('welcome');
    // return redirect()->route('login');
});

// =====================
// Guest Routes
// =====================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // Register
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});

// =====================
// Authenticated Routes
// =====================
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // =====================
    // Admin Routes
    // =====================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Users
        Route::get('users', [AdminUser::class, 'index'])->name('users.index');
        Route::get('users/create', [AdminUser::class, 'create'])->name('users.create');
        Route::post('users', [AdminUser::class, 'store'])->name('users.store');
        Route::get('users/{user}', [AdminUser::class, 'show'])->name('users.show');
        Route::get('users/{user}/edit', [AdminUser::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [AdminUser::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [AdminUser::class, 'destroy'])->name('users.destroy');

        // Games
        Route::get('games', [AdminGame::class, 'index'])->name('games.index');
        Route::get('games/create', [AdminGame::class, 'create'])->name('games.create');
        Route::post('games', [AdminGame::class, 'store'])->name('games.store');
        Route::get('games/{game}', [AdminGame::class, 'show'])->name('games.show');
        Route::get('games/{game}/edit', [AdminGame::class, 'edit'])->name('games.edit');
        Route::put('games/{game}', [AdminGame::class, 'update'])->name('games.update');
        Route::delete('games/{game}', [AdminGame::class, 'destroy'])->name('games.destroy');

        // Topups
        Route::get('topups', [AdminTopup::class, 'index'])->name('topups.index');
        Route::get('topups/create', [AdminTopup::class, 'create'])->name('topups.create');
        Route::post('topups', [AdminTopup::class, 'store'])->name('topups.store');
        Route::get('topups/{topup}', [AdminTopup::class, 'show'])->name('topups.show');
        Route::get('topups/{topup}/edit', [AdminTopup::class, 'edit'])->name('topups.edit');
        Route::put('topups/{topup}', [AdminTopup::class, 'update'])->name('topups.update');
        Route::delete('topups/{topup}', [AdminTopup::class, 'destroy'])->name('topups.destroy');

        // Payment Methods
        Route::get('payment-methods', [AdminPaymentMethod::class, 'index'])->name('payment-methods.index');
        Route::get('payment-methods/create', [AdminPaymentMethod::class, 'create'])->name('payment-methods.create');
        Route::post('payment-methods', [AdminPaymentMethod::class, 'store'])->name('payment-methods.store');
        Route::get('payment-methods/{method}/edit', [AdminPaymentMethod::class, 'edit'])->name('payment-methods.edit');
        Route::patch    ('payment-methods/{method}', [AdminPaymentMethod::class, 'update'])->name('payment-methods.update');
        Route::delete('payment-methods/{method}', [AdminPaymentMethod::class, 'destroy'])->name('payment-methods.destroy');

        // Transactions
        Route::get('transactions', [AdminTransaction::class, 'index'])->name('transactions.index');
        Route::get('transactions/{transaction}', [AdminTransaction::class, 'show'])->name('transactions.show');
        Route::patch('transactions/{transaction}/status', [AdminTransaction::class, 'updateStatus'])->name('transactions.updateStatus');
    });

    // =====================
    // User Routes
    // =====================
    Route::middleware('role:user,admin')->prefix('user')->name('user.')->group(function () {
        // Dashboard
        Route::get('dashboard', [UserDashboard::class, 'index'])->name('dashboard');

        // Topups
        Route::get('topups', [UserTopup::class, 'index'])->name('topups.index');
        Route::get('games/{game}/packages', [UserTopup::class, 'showPackages'])->name('topups.packages');
        Route::get('topups/{topup}/purchase', [UserTopup::class, 'purchaseForm'])->name('topups.purchase');
        Route::post('topups/{topup}/purchase', [UserTopup::class, 'purchase'])->name('topups.purchase.post');

        // Transactions
        Route::get('transactions/{purchase}/checkout', [UserTransaction::class, 'checkout'])->name('transactions.checkout');
        Route::post('transactions/{purchase}/pay', [UserTransaction::class, 'pay'])->name('transactions.pay');
        Route::get('transactions/{transaction}/status', [UserTransaction::class, 'status'])->name('transactions.status');
        Route::get('transactions/history', [UserTransaction::class, 'history'])->name('transactions.history');
    });
});
