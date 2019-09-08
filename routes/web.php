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

    Route::get('penugasan_pesawat/{id}/mission_brief', 'BriefController@list')->name('mission_brief.list');
    Route::get('mission_brief', 'BriefController@index')->name('mission_brief.index');
    Route::get('mission_brief/{id}', 'BriefController@edit')->name('mission_brief.edit');
    Route::get('tugas_pesawat/{id}/mission_brief/create', 'BriefController@create')->name('mission_brief.create');
    Route::get('tugas_pesawat/{id}/mission_brief/show', 'BriefController@show')->name('mission_brief.show');
    Route::post('tugas_pesawat/{id}/mission_brief', 'BriefController@store')->name('mission_brief.store');
    Route::patch('mission_brief/{id}', 'BriefController@update')->name('mission_brief.update');
    Route::delete('mission_brief/{id}', 'BriefController@destroy')->name('mission_brief.destroy');

    Route::get('penugasan_pesawat', 'PenugasanPesawatController@index')->name('penugasan_pesawat.index');
    Route::get('penugasan_pesawat/{id}', 'PenugasanPesawatController@edit')->name('penugasan_pesawat.edit');
    Route::get('permohonan/{id}/penugasan_pesawat/create', 'PenugasanPesawatController@create')->name('penugasan_pesawat.create');
    Route::get('permohonan/{id}/penugasan_pesawat/show', 'PenugasanPesawatController@show')->name('penugasan_pesawat.show');
    Route::post('permohonan/{id}/penugasan_pesawat', 'PenugasanPesawatController@store')->name('penugasan_pesawat.store');
    Route::patch('penugasan_pesawat/{id}', 'PenugasanPesawatController@update')->name('penugasan_pesawat.update');
    Route::delete('penugasan_pesawat/{id}', 'PenugasanPesawatController@destroy')->name('penugasan_pesawat.destroy');

    Route::resource('permohonan', 'PermohonanController');
    // Route::resource('permohonan/{id}/penugasan_pesawat', 'PenugasanPesawatController');
    Route::resource('pengkalan', 'PengkalanController');


    Route::prefix('scheduler')->group(function () {
        Route::get('/', 'ConfigurationSystemSchedulerController@index')->name('config.scheduler.index');
        Route::patch('{id}/update', 'ConfigurationSystemSchedulerController@update')->name('config.scheduler.update');
    });

    Route::prefix('ajax')->group(function () {
        Route::get('role', 'AjaxController@getRoleList')->name('ajax.app.role');
        Route::get('penumpang_add', 'AjaxController@addPenumpang')->name('ajax.app.penumpang_add');
        Route::get('penugasan_add', 'AjaxController@addPenugasan')->name('ajax.app.penugasan_add');
        Route::get('kasualti_add', 'AjaxController@addKasualti')->name('ajax.app.kasualti_add');
        Route::get('pesawat_add', 'AjaxController@addPesawat')->name('ajax.app.pesawat_add');
        Route::get('catatan_add', 'AjaxController@addCatatan')->name('ajax.app.catatan_add');
        Route::get('departure_add', 'AjaxController@addDeparture')->name('ajax.app.departure_add');
        Route::get('user_cat', 'AjaxController@getUserCat')->name('ajax.app.user_cat');
        Route::get('crew_add', 'AjaxController@addCrew')->name('ajax.app.crew_add');
        Route::get('barang_add', 'AjaxController@addBarang')->name('ajax.app.barang_add');
        Route::get('lokasi_add', 'AjaxController@addLokasi')->name('ajax.app.lokasi_add');
        Route::get('pegawai_add', 'AjaxController@addPegawai')->name('ajax.app.pegawai_add');
        Route::get('role/{id}', 'AjaxController@getCurrentRole')->name('ajax.app.crole');
        Route::get('permission', 'AjaxController@getPermissionList')->name('ajax.app.permission');
        Route::get('permission/{id}', 'AjaxController@getCurrentPermissionList')->name('ajax.app.cpermission');
    });
});
