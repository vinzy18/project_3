<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceReportVendor;
use App\Http\Controllers\GuestController;
use App\Models\DynamicRoute;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', 'App\Http\Controllers\Auth\AuthenticatedSessionController@create');

Route::get('/home', 'App\Http\Controllers\Admin\HomeController@index')->middleware(['auth', 'verified'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('service_request/vendor/{id}', [ServiceReportVendor::class, 'index'])->name('service.request.vendor');
    Route::get('service_request/print/{id}', [ServiceReportVendor::class, 'print'])->name('service.request.document');
    Route::post('service_request/confirm/{id}', [ServiceReportVendor::class, 'confirm'])->name('service.request.confirm');

    Route::get('asset/detail/{id}', [GuestController::class, 'asset_detail'])->name('asset.detail');
    Route::get('asset/pic/detail/{id}', [GuestController::class, 'asset_pic_detail'])->name('asset.pic.detail');
    Route::post('asset/pic/detail/find/employee', [GuestController::class, 'search_nik'])->name('asset.pic.detail.find.employee');
    Route::post('asset/pic/detail/save', [GuestController::class, 'save'])->name('asset.pic.detail.save');
});

Route::group(['namespace' => 'App\Http\Controllers\Admin', 'middleware' => ['auth']], function () {

    $routes = DynamicRoute::all();

    foreach ($routes as $route) {
        if ($route->method == 'get') {
            Route::get($route->url, $route->controller . '@' . $route->action)->name($route->name);
        }
        if ($route->method == 'post') {
            Route::post($route->url, $route->controller . '@' . $route->action)->name($route->name);
        }
        if ($route->method == 'patch') {
            Route::patch($route->url, $route->controller . '@' . $route->action)->name($route->name);
        }
        if ($route->method == 'delete') {
            Route::delete($route->url, $route->controller . '@' . $route->action)->name($route->name);
        }
    }

    // // Profile Routes
    // Route::get('/profile', 'ProfileController@edit')->name('profile.edit');
    // Route::patch('/profile', 'ProfileController@update')->name('profile.update');
    // Route::delete('/profile', 'ProfileController@destroy')->name('profile.destroy');

    // // Permissions Routes
    // Route::get('/permissions/index', 'PermissionController@index')->name('permissions.index');
    // Route::get('/permissions/datatable', 'PermissionController@indexData')->name('permissions.data');
    // Route::get('/permissions/create', 'PermissionController@create')->name('permissions.create');
    // Route::post('/permissions/store', 'PermissionController@store')->name('permissions.store');
    // Route::get('/permissions/edit/{id}', 'PermissionController@edit')->name('permissions.edit');
    // Route::post('/permissions/update/{id}', 'PermissionController@update')->name('permissions.update');
    // Route::delete('/permissions/destroy/{id}', 'PermissionController@destroy')->name('permissions.destroy');

    // // Role Routes
    // Route::get('/roles/index', 'RoleController@index')->name('roles.index');
    // Route::get('/roles/datatable', 'RoleController@indexData')->name('roles.data');
    // Route::get('/roles/show/{id}', 'RoleController@show')->name('roles.show');
    // Route::get('/roles/create', 'RoleController@create')->name('roles.create');
    // Route::post('/roles/store', 'RoleController@store')->name('roles.store');
    // Route::get('/roles/edit/{id}', 'RoleController@edit')->name('roles.edit');
    // Route::post('/roles/update/{id}', 'RoleController@update')->name('roles.update');
    // Route::delete('/roles/destroy/{id}', 'RoleController@destroy')->name('roles.destroy');

    // // Users Routes
    // Route::get('/users/index', 'UserController@index')->name('users.index');
    // Route::get('/users/datatable', 'UserController@indexData')->name('users.data');
    // Route::get('/users/show/{id}', 'UserController@show')->name('users.show');
    // Route::get('/users/create', 'UserController@create')->name('users.create');
    // Route::post('/users/store', 'UserController@store')->name('users.store');
    // Route::get('/users/edit/{id}', 'UserController@edit')->name('users.edit');
    // Route::post('/users/update/{id}', 'UserController@update')->name('users.update');
    // Route::delete('/users/destroy/{id}', 'UserController@destroy')->name('users.destroy');

    // // Menu Manager Route
    // Route::get('/menu_manager/index', 'MenuManagerController@index')->name('menu.manager.index');
    // Route::get('/menu_manager/datatable', 'MenuManagerController@indexData')->name('menu.manager.data');
    // Route::get('/menu_manager/show/{id}', 'MenuManagerController@show')->name('menu.manager.show');
    // Route::get('/menu_manager/create', 'MenuManagerController@create')->name('menu.manager.create');
    // Route::get('/menu_manager/getParentMenu', 'MenuManagerController@getParentMenu')->name('menu.manager.getParentMenu');
    // Route::post('/menu_manager/getLastMenuID', 'MenuManagerController@getLastMenuID')->name('menu.manager.getLastMenuID');
    // Route::post('/menu_manager/store', 'MenuManagerController@store')->name('menu.manager.store');
    // Route::get('/menu_manager/edit/{id}', 'MenuManagerController@edit')->name('menu.manager.edit');
    // Route::post('/menu_manager/update/{id}', 'MenuManagerController@update')->name('menu.manager.update');
    // Route::delete('/menu_manager/destroy/{id}', 'MenuManagerController@destroy')->name('menu.manager.destroy');

    Route::resource('products', ProductController::class);
});

require __DIR__.'/auth.php';
