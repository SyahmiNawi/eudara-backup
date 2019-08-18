<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::middleware('auth')->group(function() {
	Route::get('/', function () {
		return redirect()->route('dashboard.index');
	});

    Route::get('/', 'DashboardController@index')->name('dashboard.index');  
    Route::resource('gred', 'GredController');
	Route::resource('negeri', 'NegeriController');
    Route::resource('users', 'UserController');
    Route::resource('roles', 'RoleController');
    Route::resource('jawatan', 'JawatanController');
    Route::resource('kategori_pengguna', 'KategoriPenggunaController');
    Route::resource('pengkalan', 'PengkalanController');
	Route::get('role', 'AjaxController@getRoleList')->name('ajax.app.role');
	Route::get('role/{id}', 'AjaxController@getCurrentRole')->name('ajax.app.crole');
	Route::get('permission', 'AjaxController@getPermissionList')->name('ajax.app.permission');
    Route::get('permission/{id}', 'AjaxController@getCurrentPermissionList')->name('ajax.app.cpermission');


    Route::prefix('scheduler')->group(function () {
        Route::get('/', 'ConfigurationSystemSchedulerController@index')->name('config.scheduler.index');
        Route::patch('{id}/update', 'ConfigurationSystemSchedulerController@update')->name('config.scheduler.update');
    });
});
