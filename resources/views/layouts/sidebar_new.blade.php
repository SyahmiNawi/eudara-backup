<div class="sidebar" data-color="danger" data-background-color="white" data-image="">
    <div class="logo">
        <a href="#" class="simple-text logo-normal">
            Sistem <span style="text-transform:lowercase;">e</span>Udara
        </a>
    </div>
    <div class="sidebar-wrapper">
        <ul class="nav">
            <ul class="nav">
                <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="material-icons">arrow_back</i>
                        <p>Kembali</p>
                    </a>
                </li>
            </ul>
            @permission('dashboard')
                <li class="nav-item {{ request()->is('permohonan_pesawat') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('dashboard.index') }}">
                        <i class="material-icons">dashboard</i>
                        <p>Terkini</p>
                    </a>
                </li>
            @endpermission
            @if (Entrust::can('create_permohonan', true) || Entrust::can('papar_permohonan', true))
                <li
                    class="nav-item {{ (request()->is('permohonan_pesawat/permohonan/create') ? 'active' : '') || (request()->is('permohonan_pesawat/permohonan') ? 'active' : '') }}">
                    <a class="nav-link collapsed" data-toggle="collapse" href="#permohonan_pesawat"
                        aria-expanded="false">
                        <i class="material-icons">flight_takeoff</i>
                        <p>Permohonan Pesawat <b class="caret"></b></p>
                    </a>
                    <div class="collapse ml-4" id="permohonan_pesawat" style="">
                        <ul class="nav">
                            @permission('create_permohonan')
                                <li
                                    class="nav-item {{ request()->is('permohonan_pesawat/permohonan/create') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('permohonan.create') }}">
                                        <i class="material-icons">flight_takeoff</i>
                                        <p>Permohonan Baru</p>
                                    </a>
                                </li>
                            @endpermission
                            @permission('papar_permohonan')
                                <li class="nav-item {{ request()->is('permohonan_pesawat/permohonan') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('permohonan.index') }}">
                                        <i class="material-icons">flight_takeoff</i>
                                        <p>Senarai Permohonan</p>
                                    </a>
                                </li>
                            @endpermission
                        </ul>
                    </div>
                </li>
            @endif
            @permission('papar_penugasan')
                <li class="nav-item {{ request()->is('permohonan_pesawat/penugasan_pesawat') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('penugasan_pesawat.index') }}">
                        <i class="material-icons">content_paste</i>
                        <p>Penugasan Pesawat</p>
                    </a>
                </li>
            @endpermission
            @permission('papar_brief')
                <li class="nav-item {{ request()->is('permohonan_pesawat/mission_brief') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('mission_brief.index') }}">
                        <i class="material-icons">assignment</i>
                        <p>Mission Brief</p>
                    </a>
                </li>
            @endpermission
            @permission('maklumbalas')
                <li class="nav-item {{ request()->is('permohonan_pesawat/maklumbalas') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('maklumbalas.index') }}">
                        <i class="material-icons">question_answer</i>
                        <p>Maklumbalas</p>
                    </a>
                </li>
            @endpermission
            @if (Entrust::can('papar_laporan_udara', true) || Entrust::can('papar_laporan_darat', true))
                <li
                    class="nav-item {{ (request()->is('permohonan_pesawat/laporan_udara') ? 'active' : '') || (request()->is('permohonan_pesawat/laporan_darat') ? 'active' : '') }}">
                    <a class="nav-link collapsed" data-toggle="collapse" href="#laporan-operasi" aria-expanded="false">
                        <i class="material-icons">assessment</i>
                        <p>Laporan Operasi <b class="caret"></b></p>
                    </a>
                    <div class="collapse ml-4" id="laporan-operasi" style="">
                        <ul class="nav">
                            @permission('papar_laporan_udara')
                                <li
                                    class="nav-item {{ request()->is('permohonan_pesawat/laporan_udara') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('laporan_udara.index') }}">
                                        <span class="sidebar-normal"><i class="material-icons">wb_cloudy</i> Udara </span>
                                    </a>
                                </li>
                            @endpermission
                            @permission('papar_laporan_darat')
                                <li
                                    class="nav-item {{ request()->is('permohonan_pesawat/laporan_darat') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('laporan_darat.index') }}">
                                        <span class="sidebar-normal"><i class="material-icons">landscape</i> Khas Udara
                                        </span>
                                    </a>
                                </li>
                            @endpermission
                        </ul>
                    </div>
                </li>
            @endif
            @if (Entrust::can('laporan_jana', true) ||
                Entrust::can('laporan_statistik', true) ||
                Entrust::can('laporan_flying', true) ||
                Entrust::can('laporan_sortie', true))
                <li
                    class="nav-item
				{{ (request()->is('permohonan_pesawat/laporan/jana') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/laporan/statistik') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/laporan/sortie') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/laporan/flying') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/laporan/flying_hour') ? 'active' : '') }}
			">
                    <a class="nav-link collapsed" data-toggle="collapse" href="#laporan" aria-expanded="false">
                        <!-- href="./laporan.php" -->
                        <i class="material-icons">print</i>
                        <p>Laporan <b class="caret"></b></p>
                    </a>
                    <div class="collapse ml-4" id="laporan" style="">
                        <ul class="nav">
                            @permission('laporan_jana')
                                <li
                                    class="nav-item {{ request()->is('permohonan_pesawat/laporan/jana') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('laporan.jana') }}">
                                        <span class="sidebar-normal"><i class="material-icons">work</i> Jana </span>
                                    </a>
                                </li>
                            @endpermission
                            @permission('laporan_statistik')
                                <li
                                    class="nav-item {{ request()->is('permohonan_pesawat/laporan/statistik') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('laporan.statistik') }}">
                                        <span class="sidebar-normal"><i class="material-icons">equalizer</i> Statistik
                                        </span>
                                    </a>
                                </li>
                            @endpermission
                            @permission('laporan_sortie')
                                <li
                                    class="nav-item {{ request()->is('permohonan_pesawat/laporan/sortie') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('laporan.sortie') }}">
                                        <span class="sidebar-normal"><i class="material-icons">alarm</i> Sortie </span>
                                    </a>
                                </li>
                            @endpermission
                            @permission('laporan_flying')
                                <li
                                    class="nav-item {{ request()->is('permohonan_pesawat/laporan/flying') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('laporan.fly') }}">
                                        <span class="sidebar-normal"><i class="material-icons">flight_takeoff</i>Flying
                                            Hours </span>
                                    </a>
                                </li>
                            @endpermission
                            @permission('laporan_flying')
                                <li
                                    class="nav-item {{ request()->is('permohonan_pesawat/laporan/flying_hour') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('laporan.flying_hour') }}">
                                        <span class="sidebar-normal"><i class="material-icons">flight_takeoff</i> Crew
                                            Flying Hours </span>
                                    </a>
                                </li>
                            @endpermission
                        </ul>
                    </div>
                </li>
            @endif
            @permission('tetapan')
                <li
                    class="nav-item
				{{ (request()->is('permohonan_pesawat/jawatan') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/agensi') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/gred') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/pengkalan') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/negeri') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/penugasan') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/penugasan_kategori') ? 'active' : '') }}
	      	">
                    <a class="nav-link collapsed" data-toggle="collapse" href="#tetapan" aria-expanded="false">
                        <!-- href="./tetapan.php" -->
                        <i class="material-icons">print</i>
                        <p>Tetapan <b class="caret"></b></p>
                    </a>
                    <div class="collapse ml-4" id="tetapan" style="">
                        <ul class="nav">
                            <li class="nav-item {{ request()->is('permohonan_pesawat/penugasan') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('penugasan.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Penugasan </span>
                                </a>
                            </li>
                            <li
                                class="nav-item {{ request()->is('permohonan_pesawat/penugasan_kategori') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('penugasan_kategori.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Penugasan Kategori
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('permohonan_pesawat/jawatan') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('jawatan.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Jawatan </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('permohonan_pesawat/agensi') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('agensi.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Agensi </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('permohonan_pesawat/negeri') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('gred.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Gred </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('permohonan_pesawat/pengkalan') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('pangkalan.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Pangkalan </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('permohonan_pesawat/negeri') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('negeri.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Negeri </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endpermission
            @if (Entrust::can('user', true) || Entrust::can('roles', true))
                <li
                    class="nav-item
				{{ (request()->is('permohonan_pesawat/users') ? 'active' : '') ||
        (request()->is('permohonan_pesawat/roles') ? 'active' : '') }}
	      	">
                    <a class="nav-link collapsed" data-toggle="collapse" href="#pengguna" aria-expanded="false">
                        <!-- href="./tetapan.php" -->
                        <i class="material-icons">supervised_user_circle</i>
                        <p>Pengguna <b class="caret"></b></p>
                    </a>
                    <div class="collapse ml-4" id="pengguna" style="">
                        <ul class="nav">
                            @permission('user')
                                <li class="nav-item {{ request()->is('permohonan_pesawat/users') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('users.index') }}">
                                        <i class="material-icons">supervised_user_circle</i>
                                        <p>Senarai Pengguna</p>
                                    </a>
                                </li>
                            @endpermission
                            @permission('roles')
                                <li class="nav-item {{ request()->is('permohonan_pesawat/roles') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('roles.index') }}">
                                        <i class="material-icons">supervised_user_circle</i>
                                        <p>Peranan & Akses</p>
                                    </a>
                                </li>
                            @endpermission
                        </ul>
                    </div>
                </li>
            @endif
            <li class="nav-item {{ request()->is('permohonan_pesawat/profil*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('profil.index') }}">
                    <i class="material-icons">supervised_user_circle</i>
                    <p>Profil</p>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn-logout" href="./index.php">
                    <i class="material-icons">exit_to_app</i>
                    <p>Log Keluar</p>
                </a>
            </li>
        </ul>
    </div>
</div>
