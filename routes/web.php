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


Route::middleware('log')->group(function () {
    Route::get('public/maklumbalas/{id}/create', 'MaklumbalasController@create')->name('maklumbalas.create');
    Route::post('maklumbalas', 'MaklumbalasController@store')->name('maklumbalas.store');
    Route::get('public', 'MaklumbalasController@thanks')->name('maklumbalas.thanks');
    Route::middleware('auth')->group(function () {
        Route::get('/', function () {
            return redirect()->route('dashboard');
        });

        Route::get('dashboard', 'MainDashboardController@index')->name('dashboard');
        Route::get('profil', 'ProfilController@index')->name('profil.index');
        Route::get('profil/password', 'ProfilController@password')->name('profil.password');
        Route::patch('profil/password', 'ProfilController@updatePassword')->name('profile.password.update');

        Route::prefix('landing_points')->group(function () {
            Route::resource('landing', 'LandingPointController');
        });

        Route::prefix('aircrew')->group(function () {
            Route::resource('aircrew_readiness', 'ReadinessController');
            Route::resource('tasking', 'TaskingController');
            Route::resource('training', 'TrainingController');
            Route::get('aircrew_readiness/history/{id}', 'ReadinessController@history')->name('aircrew_readiness.history');
        });

        Route::prefix('maintenance')->group(function () {
            Route::resource('aircraft_maintenance', 'MaintenanceController');
            Route::resource('technical_publication', 'PublicationController');
            // Route::resource('technical_record', 'PlanningController');

            Route::get('technical_record', 'PlanningController@index')->name('technical_record.index');
            Route::get('technical_record/pesawat/{id}', 'PlanningController@pesawat')->name('technical_record.pesawat');
            Route::get('technical_record/create', 'PlanningController@create')->name('technical_record.create');
            Route::post('technical_record', 'PlanningController@store')->name('technical_record.store');
            Route::get('technical_record/{id}', 'PlanningController@show')->name('technical_record.show');
            Route::get('technical_record/{id}/edit', 'PlanningController@edit')->name('technical_record.edit');
            Route::patch('technical_record/{id}', 'PlanningController@update')->name('technical_record.update');
            Route::delete('technical_record/{id}', 'PlanningController@destroy')->name('technical_record.destroy');

        });

        Route::prefix('aircraft')->group(function () {
            Route::resource('aircraft_status', 'AircraftStatusController');
        });

        Route::prefix('administration')->group(function () {
            Route::resource('gred', 'GredController')->middleware(['permission:tetapan']);
            Route::resource('agensi', 'AgensiController')->middleware(['permission:tetapan']);
            Route::resource('negeri', 'NegeriController')->middleware(['permission:tetapan']);
            Route::resource('pangkalan', 'PengkalanController')->middleware(['permission:tetapan']);
            Route::resource('pesawat', 'PesawatController')->middleware(['permission:tetapan']);
            Route::resource('users', 'UserController')->middleware(['permission:user']);
            Route::resource('roles', 'RoleController')->middleware(['permission:roles']);
            Route::resource('jawatan', 'JawatanController')->middleware(['permission:tetapan']);
            Route::resource('scheduler_maintenance', 'SchedulerMaintenanceController')->middleware(['permission:tetapan']);
            Route::resource('penugasan', 'PenugasanController')->middleware(['permission:tetapan']);
            Route::resource('penugasan_kategori', 'PenugasanKategoriController')->middleware(['permission:tetapan']);
            Route::resource('penugasan_kategori', 'PenugasanKategoriController')->middleware(['permission:tetapan']);
            Route::get('/activity_log', 'CmsActivityController@index')->name('activity_log.index');
        });

        Route::prefix('permohonan_pesawat')->group(function () {


            Route::get('/', 'DashboardController@index')->name('dashboard.index')->middleware(['permission:dashboard']);

            // Route::resource('kategori_pengguna', 'KategoriPenggunaController');

            // MAKLUMBALAS
            Route::get('maklumbalas', 'MaklumbalasController@index')->name('maklumbalas.index')->middleware(['permission:maklumbalas']);
            Route::get('permohonan/{id}/maklumbalas', 'MaklumbalasController@list')->name('maklumbalas.list')->middleware(['permission:maklumbalas']);
            Route::get('permohonan/{id}/maklumbalas/ringkasan', 'MaklumbalasController@chart')->name('maklumbalas.chart')->middleware(['permission:maklumbalas']);
            Route::get('maklumbalas/ringkasan', 'MaklumbalasController@chartFull')->name('maklumbalas.chartFull')->middleware(['permission:maklumbalas']);

            // LAPORAN UDARA
            Route::get('laporan_udara', 'LaporanUdaraController@index')->name('laporan_udara.index')->middleware(['permission:papar_laporan_udara']);;
            Route::get('mission_brief/{id}/laporan_udara', 'LaporanUdaraController@list')->name('laporan_udara.list')->middleware(['permission:papar_laporan_udara']);
            Route::get('laporan_udara/{id}', 'LaporanUdaraController@edit')->name('laporan_udara.edit')->middleware(['permission:update_laporan_udara']);
            Route::get('mission_brief/{id}/laporan_udara/create', 'LaporanUdaraController@create')->name('laporan_udara.create')->middleware(['permission:create_laporan_udara']);
            Route::get('mission_brief/{id}/laporan_udara/show', 'LaporanUdaraController@show')->name('laporan_udara.show')->middleware(['permission:papar_laporan_udara']);
            Route::post('mission_brief/{id}/laporan_udara', 'LaporanUdaraController@store')->name('laporan_udara.store')->middleware(['permission:create_laporan_udara']);
            Route::patch('laporan_udara/{id}', 'LaporanUdaraController@update')->name('laporan_udara.update')->middleware(['permission:update_laporan_udara']);
            Route::delete('laporan_udara/{id}', 'LaporanUdaraController@destroy')->name('laporan_udara.destroy')->middleware(['permission:maklumbalas']);
            Route::get('laporan_udara/cetak/{id}', 'LaporanUdaraController@cetak')->name('laporan_udara.cetak');

            // LAPORAN PASUKAN KHAS UDARA
            Route::get('laporan_darat', 'LaporanDaratController@index')->name('laporan_darat.index')->middleware(['permission:papar_laporan_darat']);;
            Route::get('permohonan/{id}/laporan_darat', 'LaporanDaratController@list')->name('laporan_darat.list')->middleware(['permission:papar_laporan_darat']);
            Route::get('laporan_darat/{id}', 'LaporanDaratController@edit')->name('laporan_darat.edit')->middleware(['permission:update_laporan_darat']);
            Route::get('permohonan/{id}/laporan_darat/create', 'LaporanDaratController@create')->name('laporan_darat.create')->middleware(['permission:create_laporan_darat']);
            Route::get('permohonan/{id}/laporan_darat/show', 'LaporanDaratController@show')->name('laporan_darat.show')->middleware(['permission:papar_laporan_darat']);
            Route::post('permohonan/{id}/laporan_darat', 'LaporanDaratController@store')->name('laporan_darat.store')->middleware(['permission:create_laporan_darat']);
            Route::patch('laporan_darat/{id}', 'LaporanDaratController@update')->name('laporan_darat.update')->middleware(['permission:update_laporan_darat']);
            Route::delete('laporan_darat/{id}', 'LaporanDaratController@destroy')->name('laporan_darat.destroy')->middleware(['permission:maklumbalas']);
            Route::get('laporan_darat/cetak/{id}', 'LaporanDaratController@cetak')->name('laporan_darat.cetak');

            // MISSION BRIEF
            Route::get('penugasan_pesawat/{id}/mission_brief', 'BriefController@list')->name('mission_brief.list')->middleware(['permission:papar_brief']);
            Route::get('mission_brief', 'BriefController@index')->name('mission_brief.index')->middleware(['permission:papar_brief']);
            Route::get('mission_brief/{id}', 'BriefController@edit')->name('mission_brief.edit')->middleware(['permission:update_brief']);
            Route::get('tugas_pesawat/{id}/mission_brief/create', 'BriefController@create')->name('mission_brief.create')->middleware(['permission:create_brief']);
            Route::get('tugas_pesawat/{id}/mission_brief/show', 'BriefController@show')->name('mission_brief.show')->middleware(['permission:papar_brief']);
            Route::post('tugas_pesawat/{id}/mission_brief', 'BriefController@store')->name('mission_brief.store')->middleware(['permission:create_brief']);
            Route::patch('mission_brief/{id}', 'BriefController@update')->name('mission_brief.update')->middleware(['permission:update_brief']);
            Route::delete('mission_brief/{id}', 'BriefController@destroy')->name('mission_brief.destroy');

            Route::get('tugas_pesawat/{id}/brief_crew', 'BriefController@crew')->name('mission_brief.crew')->middleware(['permission:crew_brief']);;
            Route::patch('mission_brief/{id}/brief_crew', 'BriefController@crew_update')->name('mission_brief.crew.update')->middleware(['permission:crew_brief']);;
            Route::get('mission_brief/{id}/print', 'BriefController@print')->name('mission_brief.print');

            // TASK ORDER
            Route::get('penugasan_pesawat', 'PenugasanPesawatController@index')->name('penugasan_pesawat.index')->middleware(['permission:papar_penugasan']);
            Route::get('penugasan_pesawat/{id}', 'PenugasanPesawatController@edit')->name('penugasan_pesawat.edit')->middleware(['permission:update_penugasan']);
            Route::get('permohonan/{id}/penugasan_pesawat/create', 'PenugasanPesawatController@create')->name('penugasan_pesawat.create')->middleware(['permission:create_penugasan']);
            Route::get('permohonan/{id}/penugasan_pesawat/show', 'PenugasanPesawatController@show')->name('penugasan_pesawat.show')->middleware(['permission:papar_penugasan']);
            Route::post('permohonan/{id}/penugasan_pesawat', 'PenugasanPesawatController@store')->name('penugasan_pesawat.store')->middleware(['permission:create_penugasan']);
            Route::patch('penugasan_pesawat/{id}', 'PenugasanPesawatController@update')->name('penugasan_pesawat.update')->middleware(['permission:update_penugasan']);
            Route::delete('penugasan_pesawat/{id}', 'PenugasanPesawatController@destroy')->name('penugasan_pesawat.destroy');

            Route::get('penugasan_pesawat/lulus/{id}', 'PenugasanPesawatController@lulus')->name('penugasan_pesawat.lulus')->middleware(['permission:lulus_penugasan']);
            Route::get('penugasan_pesawat/tidak_lulus/{id}', 'PenugasanPesawatController@tidak_lulus')->name('penugasan_pesawat.tidak_lulus')->middleware(['permission:lulus_penugasan']);
            Route::get('penugasan_pesawat/{id}/print', 'PenugasanPesawatController@print')->name('penugasan_pesawat.print');

            // PERMOHONAN
            Route::get('permohonan', 'PermohonanController@index')->name('permohonan.index')->middleware(['permission:papar_permohonan']);
            Route::get('permohonan/{permohonan}/edit', 'PermohonanController@edit')->name('permohonan.edit')->middleware(['permission:update_permohonan']);
            Route::get('permohonan/create', 'PermohonanController@create')->name('permohonan.create')->middleware(['permission:create_permohonan']);
            Route::get('permohonan/{permohonan}', 'PermohonanController@show')->name('permohonan.show')->middleware(['permission:papar_permohonan']);
            Route::post('permohonan', 'PermohonanController@store')->name('permohonan.store')->middleware(['permission:create_permohonan']);
            Route::patch('permohonan/{permohonan}', 'PermohonanController@update')->name('permohonan.update')->middleware(['permission:update_permohonan']);
            Route::delete('permohonan/{permohonan}', 'PermohonanController@destroy')->name('permohonan.destroy');

            Route::get('permohonan/sokong/{permohonan}', 'PermohonanController@sokong')->name('permohonan.sokong')->middleware(['permission:sokong_permohonan']);
            Route::get('permohonan/selesai/{permohonan}', 'PermohonanController@selesai')->name('permohonan.selesai')->middleware(['permission:selesai_permohonan']);
            Route::post('permohonan/tidak_sokong/{permohonan}', 'PermohonanController@tidak_sokong')->name('permohonan.tidak_sokong')->middleware(['permission:sokong_permohonan']);
            Route::post('permohonan/peraku/{permohonan}', 'PermohonanController@peraku')->name('permohonan.peraku')->middleware(['permission:peraku_permohonan']);
            Route::post('permohonan/tidak_peraku/{permohonan}', 'PermohonanController@tidak_peraku')->name('permohonan.tidak_peraku')->middleware(['permission:peraku_permohonan']);
            Route::get('permohonan/lulus/{permohonan}', 'PermohonanController@lulus')->name('permohonan.lulus')->middleware(['permission:lulus_permohonan']);
            Route::post('permohonan/tidak_lulus/{permohonan}', 'PermohonanController@tidak_lulus')->name('permohonan.tidak_lulus')->middleware(['permission:lulus_permohonan']);
            Route::post('permohonan/batal/{permohonan}', 'PermohonanController@batal')->name('permohonan.batal')->middleware(['permission:batal_permohonan']);
            Route::get('permohonan/{permohonan}/print', 'PermohonanController@print')->name('permohonan.print');

            // Route::resource('laporan_udara', 'LaporanUdaraController');
            // Route::resource('permohonan/{id}/penugasan_pesawat', 'PenugasanPesawatController');
            Route::get('permohonan/{id}/passenger_manifest', 'PenumpangController@index')->name('passenger_manifest.index')->middleware(['permission:papar_passenger']);
            Route::post('permohonan/{id}/passenger_manifest', 'PenumpangController@store')->name('passenger_manifest.store')->middleware(['permission:create_passenger']);
            Route::patch('passenger_manifest/{id}', 'PenumpangController@update')->name('passenger_manifest.update')->middleware(['permission:update_passenger']);
            Route::delete('passenger_manifest/{id}', 'PenumpangController@destroy')->name('passenger_manifest.destroy')->middleware(['permission:padam_passenger']);
            Route::get('permohonan/{id}/pengisytiharan', 'PenumpangController@pengisytiharan')->name('passenger_manifest.pengisytiharan');
            Route::get('permohonan/{id}/pelepasan', 'PenumpangController@pelepasan')->name('passenger_manifest.pelepasan');
            Route::get('permohonan/{id}/pengisytiharan_en', 'PenumpangController@pengisytiharan_en')->name('passenger_manifest.pengisytiharan_en');
            Route::get('permohonan/{id}/pelepasan_en', 'PenumpangController@pelepasan_en')->name('passenger_manifest.pelepasan_en');

            Route::get('permohonan/{id}/casualty_manifest', 'KasualtiController@index')->name('casualty_manifest.index');
            Route::post('permohonan/{id}/casualty_manifest', 'KasualtiController@store')->name('casualty_manifest.store');
            Route::patch('casualty_manifest/{id}', 'KasualtiController@update')->name('casualty_manifest.update');
            Route::delete('casualty_manifest/{id}', 'KasualtiController@destroy')->name('casualty_manifest.destroy');
            Route::get('permohonan/{id}/logs', 'PermohonanController@logs')->name('permohonan.logs');


            Route::prefix('laporan')->group(function () {
                Route::get('statistik', 'LaporanController@statistik')->name('laporan.statistik')->middleware(['permission:laporan_statistik']);
                Route::get('statistik/ajax', 'LaporanController@statistikData')->name('ajax.laporan.statistik')->middleware(['permission:laporan_statistik']);
                Route::get('flying_hour', 'LaporanController@flyingHour')->name('laporan.flying_hour')->middleware(['permission:laporan_flying']);
                Route::get('flying_hour/ajax', 'LaporanController@flyingData')->name('ajax.laporan.flying')->middleware(['permission:laporan_flying']);
                Route::get('jana', 'LaporanController@jana')->name('laporan.jana')->middleware(['permission:laporan_jana']);
                Route::post('jana/ajax', 'LaporanController@janaData')->name('ajax.laporan.jana')->middleware(['permission:laporan_jana']);
                Route::get('sortie', 'LaporanController@sortie')->name('laporan.sortie')->middleware(['permission:laporan_sortie']);;
                Route::post('sortie/ajax', 'LaporanController@sortieData')->name('ajax.laporan.sortie')->middleware(['permission:laporan_sortie']);;
                Route::get('flying', 'LaporanController@fly')->name('laporan.fly')->middleware(['permission:laporan_flying']);;
                Route::post('flying/ajax', 'LaporanController@flyData')->name('ajax.laporan.fly')->middleware(['permission:laporan_flying']);;
            });

            Route::prefix('scheduler')->group(function () {
                Route::get('/', 'ConfigurationSystemSchedulerController@index')->name('config.scheduler.index');
                Route::patch('{id}/update', 'ConfigurationSystemSchedulerController@update')->name('config.scheduler.update');
            });

            Route::prefix('ajax')->group(function () {
                Route::get('role', 'AjaxController@getRoleList')->name('ajax.app.role');
                Route::get('jentera_add', 'AjaxController@addJentera')->name('ajax.app.jentera_add');
                Route::get('mangsa_add', 'AjaxController@addMangsa')->name('ajax.app.mangsa_add');
                Route::get('part_add', 'AjaxController@addPart')->name('ajax.app.part_add');
                Route::get('readiness_add', 'AjaxController@addReadiness')->name('ajax.app.readiness_add');
                Route::get('crews_add', 'AjaxController@addCrews')->name('ajax.app.crews_add');
                Route::get('peralatan_add', 'AjaxController@addPeralatan')->name('ajax.app.peralatan_add');
                Route::get('darat_add', 'AjaxController@addDarat')->name('ajax.app.darat_add');
                Route::get('penumpang_add', 'AjaxController@addPenumpang')->name('ajax.app.penumpang_add');
                Route::get('penugasan_add', 'AjaxController@addPenugasan')->name('ajax.app.penugasan_add');
                Route::get('kasualti_add', 'AjaxController@addKasualti')->name('ajax.app.kasualti_add');
                Route::get('pesawat_add', 'AjaxController@addPesawat')->name('ajax.app.pesawat_add');
                Route::get('catatan_add', 'AjaxController@addCatatan')->name('ajax.app.catatan_add');
                Route::get('departure_add', 'AjaxController@addDeparture')->name('ajax.app.departure_add');
                Route::get('user_cat', 'AjaxController@getUserCat')->name('ajax.app.user_cat');
                Route::get('flight_add', 'AjaxController@addFlight')->name('ajax.app.flight_add');
                Route::get('crew_add', 'AjaxController@addCrew')->name('ajax.app.crew_add');
                Route::get('barang_add', 'AjaxController@addBarang')->name('ajax.app.barang_add');
                Route::get('lokasi_add', 'AjaxController@addLokasi')->name('ajax.app.lokasi_add');
                Route::get('pegawai_add', 'AjaxController@addPegawai')->name('ajax.app.pegawai_add');
                Route::get('role/{id}', 'AjaxController@getCurrentRole')->name('ajax.app.crole');
                Route::get('permission', 'AjaxController@getPermissionList')->name('ajax.app.permission');
                Route::get('permission/{id}', 'AjaxController@getCurrentPermissionList')->name('ajax.app.cpermission');
                Route::get('supervisor', 'AjaxController@getSupervisorList')->name('ajax.app.supervisor');
                Route::get('getChart/{id}', 'AjaxController@getChart')->name('ajax.app.chart');
                Route::get('getChartFull', 'AjaxController@getChartFull')->name('ajax.app.chartFull');
                Route::get('cron', 'AjaxController@convertCronToString')->name('ajax.app.convert.cron');
            });
        });

        Route::get('test', 'TestController@index')->name('test.index');
        Route::post('test', 'TestController@send')->name('test.send');
    });
});
