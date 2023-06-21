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
            <li class="nav-item {{ request()->is('landing_points/landing*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('landing.index') }}">
                    <i class="material-icons">gps_not_fixed</i>
                    <p>Landing Point</p>
                </a>
            </li>
            <li class="nav-item {{ request()->is('landing_points/map') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('landing.gmap') }}">
                    <i class="material-icons">map</i>
                    <p>Map</p>
                </a>
            </li>
            <li class="nav-item {{ request()->is('landing_points/pdf*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('landing.pdf.index') }}">
                    <i class="material-icons">library_books</i>
                    <p>Document LP</p>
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
