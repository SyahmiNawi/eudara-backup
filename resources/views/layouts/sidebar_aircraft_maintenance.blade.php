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
            <li class="nav-item {{ request()->is('maintenance/aircraft_maintenance*') ? 'active' : '' }}">
                <a class="nav-link" class="relative" style="width: 220px" href="{{ route('aircraft_maintenance.index') }}">
                    <i class="material-icons">build</i>
                    <span style="font-size: 14px">Aircraft Maintenance Activity</p>
                </a>
            </li>
            <li class="nav-item {{ request()->is('maintenance/technical_publication*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('technical_publication.index') }}">
                    <i class="material-icons">description</i>
                    <p>Technical Publication</p>
                </a>
            </li>
            <li class="nav-item {{ request()->is('maintenance/technical_record*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('technical_record.index') }}">
                    <i class="material-icons">date_range</i>
                    <p>Technical Record</p>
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
