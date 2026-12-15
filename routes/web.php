<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ModelTestController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginRegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ElementController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomertController;
use App\Http\Controllers\PermissionController;

Route::get('/', function () {
    // return view('welcome');
    // return view('auth.home');
    return view('auth.login');
});


Route::controller(LoginRegisterController::class)->group(function() {
    Route::get('/register', 'register')->name('register');
    Route::post('/store', 'store')->name('store');
    Route::get('/login', 'login')->name('login');
    Route::post('/authenticate', 'authenticate')->name('authenticate');
    Route::get('/home', 'home')->name('home');
    Route::post('/logout', 'logout')->name('logout');
});

// Route::resource('test', TestController::class);
// Route::resource('products', ProductController::class)->middleware('auth');


// Route::get('/home', [HomeController::class, 'index'])->name('home');
// Route::get('/home', 'home')->name('home');
  
Route::group(['middleware' => ['auth']], function() {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);
    Route::resource('dashboard', DashboardController::class);
    Route::resource('purchase_order', PurchaseOrderController::class);
    Route::resource('model_test', ModelTestController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('element', ElementController::class);
    Route::resource('customer', CustomertController::class);
    Route::resource('permission', PermissionController::class);
  
});
