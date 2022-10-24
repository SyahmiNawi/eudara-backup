<div class="sidebar" data-color="danger" data-background-color="white" data-image="">
    <div class="logo">
        <a href="#" class="simple-text logo-normal">
            Sistem <span style="text-transform:lowercase;">e</span>Udara
        </a>
    </div>
    <div class="sidebar-wrapper">
        <ul class="nav">
            <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="material-icons">arrow_back</i>
                    <p>Kembali</p>
                </a>
            </li>
        </ul>
        <ul class="nav">
            <li class="nav-item {{ request()->is('landing_points/*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('landing.index') }}">
                    <i class="material-icons">gps_not_fixed</i>
                    <p>Landing Point</p>
                </a>
            </li>
        </ul>
    </div>
</div>
