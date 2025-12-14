<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\Admin\AccessRequestController;
use App\Http\Controllers\Customer\VideoController as CustomerVideoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {
    // Redirect based on role
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.videos.index');
        }
        return redirect()->route('customer.videos.index');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::resource('customers', CustomerController::class);
    Route::resource('videos', AdminVideoController::class);

    Route::get('access-requests', [AccessRequestController::class, 'index'])->name('access-requests.index');
    Route::post('access-requests/{accessRequest}/approve', [AccessRequestController::class, 'approve'])->name('access-requests.approve');
    Route::post('access-requests/{accessRequest}/reject', [AccessRequestController::class, 'reject'])->name('access-requests.reject');
    Route::post('access-requests/{accessRequest}/extend', [AccessRequestController::class, 'extend'])->name('access-requests.extend');
    Route::post('access-requests/{accessRequest}/revoke', [AccessRequestController::class, 'revoke'])->name('access-requests.revoke');
});

// Customer Routes
Route::prefix('customer')->middleware(['auth', 'customer'])->name('customer.')->group(function () {
    Route::get('videos', [CustomerVideoController::class, 'index'])->name('videos.index');
    Route::post('videos/{video}/request', [CustomerVideoController::class, 'requestAccess'])->name('videos.request');
    Route::get('videos/{video}/watch', [CustomerVideoController::class, 'watch'])->name('videos.watch');
});

require __DIR__ . '/auth.php';
