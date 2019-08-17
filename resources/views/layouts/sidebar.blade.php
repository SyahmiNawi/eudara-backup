<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- User profile -->
        {{--<div class="user-profile" style="background: url({{ asset('material-pro/img/background/profile-bg-2.jpg') }}) no-repeat;">--}}
        <div class="user-profile">
            <div class="ocean-dev">
                <div class="ocean">
                    <div class="wave"></div>
                    <div class="wave"></div>
                </div>
            </div>
            <!-- User profile image -->
            <div class="profile-img"> <img src="{{ asset('img/logo-transparent-2.png') }}" alt="user" /> </div>
            <!-- User profile text-->
            <div class="profile-text">
                <a href="#" class="dropdown-toggle u-dropdown" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true">Hi, Name</a>
                <div class="dropdown-menu animated flipInY">
                    <a href="" class="dropdown-item">
                        <i class="ti-user"></i> My Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="" class="dropdown-item btn-logout">
                        <i class="fa fa-power-off"></i> Logout
                    </a>
                </div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="nav-small-cap">KWAP MENU</li>
                <li>
                    <a class="waves-effect waves-dark" href="/" aria-expanded="false">
                        <i class="mdi mdi-gauge"></i>
                        <span class="hide-menu">Dashboard </span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('notification.index') }}" aria-expanded="false">
                        <i class="mdi mdi-gauge"></i>
                        <span class="hide-menu">Notification</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="#" aria-expanded="false">
                        <i class="mdi mdi-gauge"></i>
                        <span class="hide-menu">Hadith</span>
                    </a>
                </li>
                <li>
                    <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false">
                        <i class="mdi mdi-briefcase"></i>
                        <span class="hide-menu">Settings</span>
                    </a>
                    <ul aria-expanded="true" class="collapse out" style="">
                        <li><a href="{{ route('users.index') }}">CMS Users</a></li>
                        <li><a href="{{ route('roles.index') }}">Roles & Permission</a></li>
                        <li><a href="{{ route('config.scheduler.index') }}">Cron Scheduler</a></li>
                    </ul>
                </li>
                <li>
                    <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false">
                        <i class="mdi mdi-settings"></i>
                        <span class="hide-menu">System Log</span>
                    </a>
                    <ul aria-expanded="true" class="collapse out" style="#">
                        <li><a href="{{ route('system.log') }}">User Log</a></li>
                        <li><a href="{{ route('system.error.log') }}">Error Log</a></li>
                        <li><a href="{{ route('system.api.log') }}">API Log</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
    <div class="sidebar-footer">
        <a href="#" class="link btn-logout" data-toggle="tooltip" title="Logout"><i class="mdi mdi-power"></i></a>
    </div>
</aside>