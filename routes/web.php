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
	Route::resource('users', 'UserController');
	Route::resource('roles', 'RoleController');
	Route::resource('notification', 'NotificationBlastController');
	Route::get('role', 'AjaxController@getRoleList')->name('ajax.app.role');
	Route::get('role/{id}', 'AjaxController@getCurrentRole')->name('ajax.app.crole');
	Route::get('permission', 'AjaxController@getPermissionList')->name('ajax.app.permission');
    Route::get('permission/{id}', 'AjaxController@getCurrentPermissionList')->name('ajax.app.cpermission');
    Route::post('clear/error_log', 'AjaxController@clearErrorLog')->name('ajax.app.error.cleared');
    Route::get('cron', 'AjaxController@convertCronToString')->name('ajax.app.convert.cron');

    Route::prefix('system')->group(function () {
        Route::get('log', 'SystemLogController@index')->name('system.log');
        Route::get('error/log', 'SystemLogController@error')->name('system.error.log');
        Route::get('api/log', 'SystemLogController@api')->name('system.api.log');
    });

    Route::prefix('report')->group(function () {
        Route::post('generate', 'ReportController@generateReport')->name('report.generate');
    });

    Route::prefix('scheduler')->group(function () {
        Route::get('/', 'ConfigurationSystemSchedulerController@index')->name('config.scheduler.index');
        Route::patch('{id}/update', 'ConfigurationSystemSchedulerController@update')->name('config.scheduler.update');
    });
});
