<div class="sidebar" data-color="danger" data-background-color="white" data-image="">
    <div class="logo">
        <a href="{{ route('dashboard') }}" class="simple-text logo-normal">
            Sistem <span style="text-transform:lowercase;">e</span>Udara
        </a>
    </div>
    <div class="sidebar-wrapper sidebar-flex">
        <ul class="nav">
            <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="material-icons">dashboard</i>
                    <p>Dashboard</p>
                </a>
            </li>
            @permission('papar_permohonan')
            <li class="nav-item {{ request()->is('/permohonan_pesawat') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard.index') }}">
                    <i class="material-icons">airplanemode_active</i>
                    <p>Permohonan Pesawat</p>
                </a>
            </li>
            @endpermission
            @permission('display_landing')
            <li class="nav-item {{ request()->is('landing_points/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('landing.index') }}">
                    <i class="material-icons">gps_not_fixed</i>
                    <p>Landing Point</p>
                </a>
            </li>
            @endpermission
            @permission('display_aircraft_status')
            <li class="nav-item {{ request()->is('aircraft/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('aircraft_status.index') }}">
                    <i class="material-icons">airplanemode_inactive</i>
                    <p>Aircraft Status</p>
                </a>
            </li>
            @endpermission
            @permission('display_drone_status')
            <li class="nav-item {{ request()->is('drone/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('drone_status.index') }}">
                    <i class="material-icons">group_work</i>
                    <p>Drone Status</p>
                </a>
            </li>
            @endpermission
            @permission('display_maintenance')
            @php
                $count = App\Models\Maintenance::where('status', 2)->count();
            @endphp
            <li class="nav-item {{ request()->is('maintenance/*') ? 'active' : '' }}">
                <a class="nav-link set-relative" class="relative" style="width: 220px" href="{{ route('aircraft_maintenance.index') }}">
                    <i class="material-icons">build</i>
                    <span style="font-size: 14px">Aircraft Maintenance Activity</p>
                    @if ($count)
                        <div class="bullet-num text-white">
                            {{ $count }}
                        </div>
                    @endif
                </a>
            </li>
            @endpermission
            @permission('display_readiness')
            <li class="nav-item {{ request()->is('aircrew/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('aircrew_readiness.index') }}">
                    <i class="material-icons">group</i>
                    <p>Aircrew Readiness</p>
                </a>
            </li>
            @endpermission
            @permission('administrator')
            <li class="nav-item {{ request()->is('administration/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('users.index') }}">
                    <i class="material-icons">verified_user</i>
                    <p>Administration</p>
                </a>
            </li>
            @endpermission
            <li class="nav-item {{ request()->is('profil*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('profil.index') }}">
                    <i class="material-icons">supervised_user_circle</i>
                    <p>Profil</p>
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
