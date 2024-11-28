<div class="sidebar" data-color="danger" data-background-color="white" data-image="">
    <div class="logo">
        <a href="{{ route('dashboard') }}" class="simple-text logo-normal">
            Sistem <span style="text-transform:lowercase;">e</span>Udara
        </a>
    </div>
    <div class="sidebar-wrapper sidebar-flex">
        <ul class="nav">
            <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                <a class="nav-link" href="#" id="sidebar_back_button">
                    <i class="material-icons">arrow_back</i>
                    <p>Kembali</p>
                </a>
            </li>
            @permission('tetapan')
                <li
                    class="nav-item
				{{ (request()->is('administration/jawatan*') ? 'active' : '') ||
        (request()->is('administration/agensi*') ? 'active' : '') ||
        (request()->is('administration/gred*') ? 'active' : '') ||
        (request()->is('administration/pengkalan*') ? 'active' : '') ||
        (request()->is('administration/negeri*') ? 'active' : '') ||
        (request()->is('administration/daerah*') ? 'active' : '') ||
        (request()->is('administration/penugasan*') ? 'active' : '') ||
        (request()->is('administration/scheduler_maintenance*') ? 'active' : '') ||
        (request()->is('administration/calendar_maintenance*') ? 'active' : '') ||
        (request()->is('administration/pesawat*') ? 'active' : '') ||
        (request()->is('administration/drones*') ? 'active' : '') ||
        (request()->is('administration/penugasan_kategori*') ? 'active' : '') }}
	      	">
                    <a class="nav-link collapsed" data-toggle="collapse" href="#tetapan" aria-expanded="false">
                        <!-- href="./tetapan.php" -->
                        <i class="material-icons">print</i>
                        <p>Tetapan <b class="caret"></b></p>
                    </a>
                    <div class="collapse ml-4" id="tetapan" style="">
                        <ul class="nav">
                            <li class="nav-item {{ request()->is('administration/penugasan') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('penugasan.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Penugasan </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/penugasan_kategori') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('penugasan_kategori.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Penugasan Kategori
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/jawatan') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('jawatan.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Jawatan </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/agensi') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('agensi.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Agensi </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/gred') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('gred.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Gred </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/pengkalan') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('pangkalan.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Pangkalan </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/pesawat') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('pesawat.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Pesawat </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/drones') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('drones.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Drones </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/negeri') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('negeri.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Negeri </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/daerah') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('daerah.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Daerah </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/scheduler_maintenance') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('scheduler_maintenance.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Scheduler Maintenance </span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->is('administration/calendar_maintenance') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('calendar_maintenance.index') }}">
                                    <span class="sidebar-normal"><i class="material-icons">work</i> Calendar Maintenance </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endpermission
            @if (Entrust::can('user', true) || Entrust::can('roles', true))
                <li
                    class="nav-item
            {{ (request()->is('administration/users') ? 'active' : '') ||
                (request()->is('administration/roles') ? 'active' : '') }}
          ">
                    <a class="nav-link collapsed" data-toggle="collapse" href="#pengguna" aria-expanded="false">
                        <!-- href="./tetapan.php" -->
                        <i class="material-icons">supervised_user_circle</i>
                        <p>Pengguna <b class="caret"></b></p>
                    </a>
                    <div class="collapse ml-4" id="pengguna" style="">
                        <ul class="nav">
                            @permission('user')
                                <li class="nav-item {{ request()->is('administration/users') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('users.index') }}">
                                        <i class="material-icons">supervised_user_circle</i>
                                        <p>Senarai Pengguna</p>
                                    </a>
                                </li>
                            @endpermission
                            @permission('roles')
                                <li class="nav-item {{ request()->is('administration/roles') ? 'active' : '' }}">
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
            <li class="nav-item {{ request()->is('administration/activity_log') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('activity_log.index') }}">
                    <i class="material-icons">folder</i>
                    <p>Activity Log</p>
                </a>
            </li>
        </ul>
        <ul class="nav">
            <li class="nav-item">
                <a class="nav-link btn-logout" href="./index.php">
                    <i class="material-icons">exit_to_app</i>
                    <p>Log Keluar</p>
                </a>
            </li>
        </ul>
    </div>
</div>
