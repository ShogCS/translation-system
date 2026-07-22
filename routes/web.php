<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\AdminController;

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/requester', [RequestController::class, 'requesterIndex'])->middleware('role:1')->name('requester.index');
Route::get('/manager', [RequestController::class, 'managerIndex'])->middleware('role:2')->name('manager.index');
Route::get('/translator', [RequestController::class, 'translatorIndex'])->middleware('role:3')->name('translator.index');
Route::post('/submit-request', [RequestController::class, 'store'])->middleware('auth')->name('requests.store');
Route::post('/requests/{id}/approve', [RequestController::class, 'approve'])->middleware('role:2');
Route::post('/requests/{id}/reject', [RequestController::class, 'reject'])->middleware('role:2');
Route::post('/requests/{id}/translate', [RequestController::class, 'translate'])->middleware('role:3');
Route::get('/requests/{id}/download/{type}', [RequestController::class, 'download'])->middleware('auth')->name('requests.download');

Route::get('/admin', [AdminController::class, 'dashboard'])->middleware('role:4')->name('admin.index');
Route::get('/admin/requests', [AdminController::class, 'index'])->middleware('role:4');
Route::get('/admin/users', [AdminController::class, 'users'])->middleware('role:4');
Route::post('/admin/users', [AdminController::class, 'createUser'])->middleware('role:4')->name('admin.users.store');
Route::delete('/admin/users/{employee_id}', [AdminController::class, 'deleteUser'])->middleware('role:4')->name('admin.users.destroy');

Route::get('/test-login', function () {
    $credentials = ['employee_id' => 'EMP1001', 'password' => 'password123'];
    if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
        return 'Success: ' . \Illuminate\Support\Facades\Auth::user()->full_name;
    }
    return 'Failed - no matching user found (expected, since we have no data yet).';
});

Route::get('/test-login-manager', function () {
    $credentials = ['employee_id' => 'EMP2001', 'password' => 'password123'];
    if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
        return 'Success: ' . \Illuminate\Support\Facades\Auth::user()->full_name;
    }
    return 'Failed - no matching user found.';
});

Route::get('/test-login-translator', function () {
    $credentials = ['employee_id' => 'EMP3001', 'password' => 'password123'];
    if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
        return 'Success: ' . \Illuminate\Support\Facades\Auth::user()->full_name;
    }
    return 'Failed - no matching user found.';
});

Route::get('/test-login-admin', function () {
    $credentials = ['employee_id' => 'EMP4001', 'password' => 'password123'];
    if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
        return 'Success: ' . \Illuminate\Support\Facades\Auth::user()->full_name;
    }
    return 'Failed - no matching user found.';
});

Route::get('/manager-dashboard', function () {
    return 'Welcome, Manager!';
})->middleware('role:2');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-upload', function () {
    return view('test-upload');
});

Route::get('/test-approve', function () {
    return view('test-approve');
});

Route::get('/test-translate', function () {
    return view('test-translate');
});

Route::get('/test-admin', function () {
    return view('test-admin');
});