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
            <li class="nav-item {{ request()->is('aircrew/aircrew_readiness*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('aircrew_readiness.index') }}">
                    <i class="material-icons">group</i>
                    <p>Aircrew Readiness</p>
                </a>
            </li>
            <li class="nav-item {{ request()->is('aircrew/training*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('training.index') }}">
                    <i class="material-icons">directions_run</i>
                    <p>Training Scheduler</p>
                </a>
            </li>
            <li class="nav-item {{ request()->is('aircrew/tasking*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('tasking.index') }}">
                    <i class="material-icons">directions_walk</i>
                    <p>Tasking Scheduler</p>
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
