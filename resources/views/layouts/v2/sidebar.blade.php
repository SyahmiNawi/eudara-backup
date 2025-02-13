<aside class="app-sidebar sticky" id="sidebar">

    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="{{ route('dashboard') }}" class="header-logo">
            <div class="tw-flex tw-items-center tw-justify-center">
                <img src="{{ asset('img/eudara.png') }}" alt="logo" class="tw-h-8 tw-w-8">
                <span class="side-menu__label">Sistem eUdara</span>

            </div>
        </a>
    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24"
                    viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>
            <ul class="main-menu">
                @if (isset($type) ? $type != 'main' : false)
                    <li class="slide">
                        <a href="{{ route('dashboard') }}" class="side-menu__item">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                <title>arrow-left</title>
                                <path d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z" />
                            </svg>
                            <span class="side-menu__label">Menu Utama</span>
                        </a>
                    </li>
                @endif

                @if (isset($type) ? $type == 'main' : false)
                    <li class="slide">
                        <a href="{{ route('dashboard') }}"
                            class="side-menu__item {{ request()->is('dashboard') ? 'active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                <title>home</title>
                                <path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" />
                            </svg>
                            <span class="side-menu__label">Dashboards</span>
                        </a>
                    </li>
                    @permission('papar_permohonan')
                        <li class="slide">
                            <a href="{{ route('dashboard.index') }}"
                                class="side-menu__item {{ request()->is('permohonan_pesawat*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg"  class="side-menu__icon" viewBox="0 0 24 24"><title>airplane</title><path d="M20.56 3.91C21.15 4.5 21.15 5.45 20.56 6.03L16.67 9.92L18.79 19.11L17.38 20.53L13.5 13.1L9.6 17L9.96 19.47L8.89 20.53L7.13 17.35L3.94 15.58L5 14.5L7.5 14.87L11.37 11L3.94 7.09L5.36 5.68L14.55 7.8L18.44 3.91C19 3.33 20 3.33 20.56 3.91Z" /></svg>
                                <span class="side-menu__label">Permohonan Pesawat</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('display_landing')
                        <li class="slide">
                            <a href="{{ route('landing.index') }}"
                                class="side-menu__item {{ request()->is('landing_points*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><title>crosshairs</title><path d="M3.05,13H1V11H3.05C3.5,6.83 6.83,3.5 11,3.05V1H13V3.05C17.17,3.5 20.5,6.83 20.95,11H23V13H20.95C20.5,17.17 17.17,20.5 13,20.95V23H11V20.95C6.83,20.5 3.5,17.17 3.05,13M12,5A7,7 0 0,0 5,12A7,7 0 0,0 12,19A7,7 0 0,0 19,12A7,7 0 0,0 12,5Z" /></svg>
                                <span class="side-menu__label">Landing Point</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('display_aircraft_status')
                        <li class="slide">
                            <a href="{{ route('aircraft_status.index') }}"
                                class="side-menu__item {{ request()->is('aircraft_status*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><title>airplane-cog</title><path d="M15.73 12.81C14.76 13.33 13.92 14.07 13.29 14.96L11.55 11.63L7.66 15.5L8 18L6.95 19.06L5.18 15.87L2 14.11L3.06 13.05L5.54 13.4L9.43 9.5L2 5.62L3.41 4.21L12.61 6.33L16.5 2.44C17.08 1.85 18.03 1.85 18.62 2.44C19.2 3.03 19.2 4 18.62 4.56L14.73 8.45L15.73 12.81M23.8 20.4C23.9 20.4 23.9 20.5 23.8 20.6L22.8 22.3C22.7 22.4 22.6 22.4 22.5 22.4L21.3 22C21 22.2 20.8 22.3 20.5 22.5L20.3 23.8C20.3 23.9 20.2 24 20.1 24H18.1C18 24 17.9 23.9 17.8 23.8L17.6 22.5C17.3 22.4 17 22.2 16.8 22L15.6 22.5C15.5 22.5 15.4 22.5 15.3 22.4L14.3 20.7C14.2 20.6 14.3 20.5 14.4 20.4L15.5 19.6V18.6L14.4 17.8C14.3 17.7 14.3 17.6 14.3 17.5L15.3 15.8C15.4 15.7 15.5 15.7 15.6 15.7L16.8 16.2C17.1 16 17.3 15.9 17.6 15.7L17.8 14.4C17.8 14.3 17.9 14.2 18.1 14.2H20.1C20.2 14.2 20.3 14.3 20.3 14.4L20.5 15.7C20.8 15.8 21.1 16 21.4 16.2L22.6 15.7C22.7 15.7 22.9 15.7 22.9 15.8L23.9 17.5C24 17.6 23.9 17.7 23.8 17.8L22.7 18.6V19.6L23.8 20.4M20.5 19C20.5 18.2 19.8 17.5 19 17.5S17.5 18.2 17.5 19 18.2 20.5 19 20.5 20.5 19.8 20.5 19Z" /></svg>
                                <span class="side-menu__label">Aircraft Status</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('display_drone_status')
                        <li class="slide">
                            <a href="{{ route('drone_status.index') }}"
                                class="side-menu__item {{ request()->is('drone_status*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><title>quadcopter</title><path d="M5.5,1C8,1 10,3 10,5.5C10,6.38 9.75,7.2 9.31,7.9L9.41,8H14.59L14.69,7.9C14.25,7.2 14,6.38 14,5.5C14,3 16,1 18.5,1C21,1 23,3 23,5.5C23,8 21,10 18.5,10C17.62,10 16.8,9.75 16.1,9.31L15,10.41V13.59L16.1,14.69C16.8,14.25 17.62,14 18.5,14C21,14 23,16 23,18.5C23,21 21,23 18.5,23C16,23 14,21 14,18.5C14,17.62 14.25,16.8 14.69,16.1L14.59,16H9.41L9.31,16.1C9.75,16.8 10,17.62 10,18.5C10,21 8,23 5.5,23C3,23 1,21 1,18.5C1,16 3,14 5.5,14C6.38,14 7.2,14.25 7.9,14.69L9,13.59V10.41L7.9,9.31C7.2,9.75 6.38,10 5.5,10C3,10 1,8 1,5.5C1,3 3,1 5.5,1M5.5,3A2.5,2.5 0 0,0 3,5.5A2.5,2.5 0 0,0 5.5,8A2.5,2.5 0 0,0 8,5.5A2.5,2.5 0 0,0 5.5,3M5.5,16A2.5,2.5 0 0,0 3,18.5A2.5,2.5 0 0,0 5.5,21A2.5,2.5 0 0,0 8,18.5A2.5,2.5 0 0,0 5.5,16M18.5,3A2.5,2.5 0 0,0 16,5.5A2.5,2.5 0 0,0 18.5,8A2.5,2.5 0 0,0 21,5.5A2.5,2.5 0 0,0 18.5,3M18.5,16A2.5,2.5 0 0,0 16,18.5A2.5,2.5 0 0,0 18.5,21A2.5,2.5 0 0,0 21,18.5A2.5,2.5 0 0,0 18.5,16M3.91,17.25L5.04,17.91C5.17,17.81 5.33,17.75 5.5,17.75A0.75,0.75 0 0,1 6.25,18.5L6.24,18.6L7.37,19.25L7.09,19.75L5.96,19.09C5.83,19.19 5.67,19.25 5.5,19.25A0.75,0.75 0 0,1 4.75,18.5L4.76,18.4L3.63,17.75L3.91,17.25M3.63,6.25L4.76,5.6L4.75,5.5A0.75,0.75 0 0,1 5.5,4.75C5.67,4.75 5.83,4.81 5.96,4.91L7.09,4.25L7.37,4.75L6.24,5.4L6.25,5.5A0.75,0.75 0 0,1 5.5,6.25C5.33,6.25 5.17,6.19 5.04,6.09L3.91,6.75L3.63,6.25M16.91,4.25L18.04,4.91C18.17,4.81 18.33,4.75 18.5,4.75A0.75,0.75 0 0,1 19.25,5.5L19.24,5.6L20.37,6.25L20.09,6.75L18.96,6.09C18.83,6.19 18.67,6.25 18.5,6.25A0.75,0.75 0 0,1 17.75,5.5L17.76,5.4L16.63,4.75L16.91,4.25M16.63,19.25L17.75,18.5A0.75,0.75 0 0,1 18.5,17.75C18.67,17.75 18.83,17.81 18.96,17.91L20.09,17.25L20.37,17.75L19.25,18.5A0.75,0.75 0 0,1 18.5,19.25C18.33,19.25 18.17,19.19 18.04,19.09L16.91,19.75L16.63,19.25Z" /></svg>
                                <span class="side-menu__label">Drone Status</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('display_maintenance')
                        <li class="slide">
                            <a href="{{ route('aircraft_maintenance.index') }}"
                                class="side-menu__item {{ request()->is('aircraft_maintenance*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>wrench</title>
                                    <path
                                        d="M22.7,19L13.6,9.9C14.5,7.6 14,4.9 12.1,3C10.1,1 7.1,0.6 4.7,1.7L9,6L6,9L1.6,4.7C0.4,7.1 0.9,10.1 2.9,12.1C4.8,14 7.5,14.5 9.8,13.6L18.9,22.7C19.3,23.1 19.9,23.1 20.3,22.7L22.6,20.4C23.1,20 23.1,19.3 22.7,19Z" />
                                </svg>
                                <span class="side-menu__label">Aircraft Maintenance Activity</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('display_readiness')
                        <li class="slide">
                            <a href="{{ route('aircrew_readiness.index') }}"
                                class="side-menu__item {{ request()->is('aircrew_readiness*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>account-group</title>
                                    <path
                                        d="M12,5.5A3.5,3.5 0 0,1 15.5,9A3.5,3.5 0 0,1 12,12.5A3.5,3.5 0 0,1 8.5,9A3.5,3.5 0 0,1 12,5.5M5,8C5.56,8 6.08,8.15 6.53,8.42C6.38,9.85 6.8,11.27 7.66,12.38C7.16,13.34 6.16,14 5,14A3,3 0 0,1 2,11A3,3 0 0,1 5,8M19,8A3,3 0 0,1 22,11A3,3 0 0,1 19,14C17.84,14 16.84,13.34 16.34,12.38C17.2,11.27 17.62,9.85 17.47,8.42C17.92,8.15 18.44,8 19,8M5.5,18.25C5.5,16.18 8.41,14.5 12,14.5C15.59,14.5 18.5,16.18 18.5,18.25V20H5.5V18.25M0,20V18.5C0,17.11 1.89,15.94 4.45,15.6C3.86,16.28 3.5,17.22 3.5,18.25V20H0M24,20H20.5V18.25C20.5,17.22 20.14,16.28 19.55,15.6C22.11,15.94 24,17.11 24,18.5V20Z" />
                                </svg>
                                <span class="side-menu__label">Aircrew Readiness</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('administrator')
                        <li class="slide">
                            <a href="{{ route('users.index') }}"
                                class="side-menu__item {{ request()->is('administration/*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>verified-user</title>
                                    <path
                                        d="M12,2C6.48,2 2,6.48 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12C22,6.48 17.52,2 12,2M12,4A8,8 0 0,1 20,12A8
        ,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M12,7A2.5,2.5 0 0,0 9.5,9.5A2.5,2.5 0 0,0 12,12A2.5,2.5 0 0,0 14.5,9.5A2.5,2.5 0 0,0 12,7M12,14A5,5 0 0,0 7,19A5,5 0 0,0 12,24A5,5 0 0,0 17,19A5,5 0 0,0 12,14Z" />
                                </svg>
                                <span class="side-menu__label">Administration</span>
                            </a>
                        </li>
                    @endpermission
                    <li class="slide">
                        <a href="{{ route('profil.index') }}"
                            class="side-menu__item {{ request()->is('profil*') ? 'active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                <title>supervised-user-circle</title>
                                <path
                                    d="M12,2C6.48,2 2,6.48 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12C22,6.48 17.52,2 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M12,7A2.5,2.5 0 0,0 9.5,9.5A2.5,2.5 0 0,0 12,12A2.5,2.5 0 0,0 14.5,9.5A2.5,2.5 0 0,0 12,7Z" />
                            </svg>
                            <span class="side-menu__label">Profil</span>
                        </a>
                    </li>
                @endif

                @if (isset($type) ? $type == 'drone' : false)
                    @permission('display_drone_status')
                        <li class="slide">
                            <a href="{{ route('dashboard.drone') }}"
                                class="side-menu__item {{ request()->is('drone/dashboard') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>home</title>
                                    <path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" />
                                </svg>
                                <span class="side-menu__label">Dashboards</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('display_drone_status')
                        <li class="slide">
                            <a href="{{ route('drone_status.index') }}"
                                class="side-menu__item {{ request()->is('drone/drone_status*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>quadcopter</title>
                                    <path
                                        d="M5.5,1C8,1 10,3 10,5.5C10,6.38 9.75,7.2 9.31,7.9L9.41,8H14.59L14.69,7.9C14.25,7.2 14,6.38 14,5.5C14,3 16,1 18.5,1C21,1 23,3 23,5.5C23,8 21,10 18.5,10C17.62,10 16.8,9.75 16.1,9.31L15,10.41V13.59L16.1,14.69C16.8,14.25 17.62,14 18.5,14C21,14 23,16 23,18.5C23,21 21,23 18.5,23C16,23 14,21 14,18.5C14,17.62 14.25,16.8 14.69,16.1L14.59,16H9.41L9.31,16.1C9.75,16.8 10,17.62 10,18.5C10,21 8,23 5.5,23C3,23 1,21 1,18.5C1,16 3,14 5.5,14C6.38,14 7.2,14.25 7.9,14.69L9,13.59V10.41L7.9,9.31C7.2,9.75 6.38,10 5.5,10C3,10 1,8 1,5.5C1,3 3,1 5.5,1M5.5,3A2.5,2.5 0 0,0 3,5.5A2.5,2.5 0 0,0 5.5,8A2.5,2.5 0 0,0 8,5.5A2.5,2.5 0 0,0 5.5,3M5.5,16A2.5,2.5 0 0,0 3,18.5A2.5,2.5 0 0,0 5.5,21A2.5,2.5 0 0,0 8,18.5A2.5,2.5 0 0,0 5.5,16M18.5,3A2.5,2.5 0 0,0 16,5.5A2.5,2.5 0 0,0 18.5,8A2.5,2.5 0 0,0 21,5.5A2.5,2.5 0 0,0 18.5,3M18.5,16A2.5,2.5 0 0,0 16,18.5A2.5,2.5 0 0,0 18.5,21A2.5,2.5 0 0,0 21,18.5A2.5,2.5 0 0,0 18.5,16M3.91,17.25L5.04,17.91C5.17,17.81 5.33,17.75 5.5,17.75A0.75,0.75 0 0,1 6.25,18.5L6.24,18.6L7.37,19.25L7.09,19.75L5.96,19.09C5.83,19.19 5.67,19.25 5.5,19.25A0.75,0.75 0 0,1 4.75,18.5L4.76,18.4L3.63,17.75L3.91,17.25M3.63,6.25L4.76,5.6L4.75,5.5A0.75,0.75 0 0,1 5.5,4.75C5.67,4.75 5.83,4.81 5.96,4.91L7.09,4.25L7.37,4.75L6.24,5.4L6.25,5.5A0.75,0.75 0 0,1 5.5,6.25C5.33,6.25 5.17,6.19 5.04,6.09L3.91,6.75L3.63,6.25M16.91,4.25L18.04,4.91C18.17,4.81 18.33,4.75 18.5,4.75A0.75,0.75 0 0,1 19.25,5.5L19.24,5.6L20.37,6.25L20.09,6.75L18.96,6.09C18.83,6.19 18.67,6.25 18.5,6.25A0.75,0.75 0 0,1 17.75,5.5L17.76,5.4L16.63,4.75L16.91,4.25M16.63,19.25L17.75,18.5A0.75,0.75 0 0,1 18.5,17.75C18.67,17.75 18.83,17.81 18.96,17.91L20.09,17.25L20.37,17.75L19.25,18.5A0.75,0.75 0 0,1 18.5,19.25C18.33,19.25 18.17,19.19 18.04,19.09L16.91,19.75L16.63,19.25Z" />
                                </svg>
                                <span class="side-menu__label">Drone Status</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('display_drone_location')
                        <li class="slide">
                            <a href="{{ route('location.index') }}"
                                class="side-menu__item {{ request()->is('drone_location/location*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon"viewBox="0 0 24 24">
                                    <title>map-marker-multiple</title>
                                    <path
                                        d="M14,11.5A2.5,2.5 0 0,0 16.5,9A2.5,2.5 0 0,0 14,6.5A2.5,2.5 0 0,0 11.5,9A2.5,2.5 0 0,0 14,11.5M14,2C17.86,2 21,5.13 21,9C21,14.25 14,22 14,22C14,22 7,14.25 7,9A7,7 0 0,1 14,2M5,9C5,13.5 10.08,19.66 11,20.81L10,22C10,22 3,14.25 3,9C3,5.83 5.11,3.15 8,2.29C6.16,3.94 5,6.33 5,9Z" />
                                </svg>
                                <span class="side-menu__label">Drone Location</span>
                            </a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('location.gmap') }}"
                                class="side-menu__item {{ request()->is('drone_location/map') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>map</title>
                                    <path
                                        d="M15,19L9,16.89V5L15,7.11M20.5,3C20.44,3 20.39,3 20.34,3L15,5.1L9,3L3.36,4.9C3.15,4.97 3,5.15 3,5.38V20.5A0.5,0.5 0 0,0 3.5,21C3.55,21 3.61,21 3.66,20.97L9,18.9L15,21L20.64,19.1C20.85,19 21,18.85 21,18.62V3.5A0.5,0.5 0 0,0 20.5,3Z" />
                                </svg>
                                <span class="side-menu__label">Map</span>
                            </a>
                        </li>
                    @endpermission
                @endif

                @if (isset($type) ? $type == 'aircraft_status' : false)
                    @permission('display_aircraft_status')
                        <li class="slide">
                            <a href="{{ route('aircraft_status.index') }}"
                                class="side-menu__item {{ request()->is('aircraft/*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>airplane-check</title>
                                    <path
                                        d="M15.97 13.83C15.08 14.35 14.34 15.09 13.82 16L11.55 11.63L7.66 15.5L8 18L6.95 19.06L5.18 15.87L2 14.11L3.06 13.05L5.54 13.4L9.43 9.5L2 5.62L3.41 4.21L12.61 6.33L16.5 2.44C17.08 1.85 18.03 1.85 18.62 2.44C19.2 3.03 19.2 4 18.62 4.56L14.73 8.45L15.97 13.83M21.34 15.84L17.75 19.43L16.16 17.84L15 19L17.75 22L22.5 17.25L21.34 15.84Z" />
                                </svg>
                                <span class="side-menu__label">Aircraft Status</span>
                            </a>
                        </li>
                    @endpermission
                @endif

                @if (isset($type) ? $type == 'maintenance' : false)
                    @if (Entrust::can('display_maintenance'))
                        <li class="slide">
                            <a href="{{ route('aircraft_maintenance.index') }}"
                                class="side-menu__item {{ request()->is('maintenance/aircraft_maintenance*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>wrench</title>
                                    <path
                                        d="M22.7,19L13.6,9.9C14.5,7.6 14,4.9 12.1,3C10.1,1 7.1,0.6 4.7,1.7L9,6L6,9L1.6,4.7C0.4,7.1 0.9,10.1 2.9,12.1C4.8,14 7.5,14.5 9.8,13.6L18.9,22.7C19.3,23.1 19.9,23.1 20.3,22.7L22.6,20.4C23.1,20 23.1,19.3 22.7,19Z" />
                                </svg>
                                <span class="side-menu__label">Aircraft Maintenance Activity</span>
                            </a>
                        </li>
                    @endif
                    @if (Entrust::can('display_publication'))
                        <li class="slide">
                            <a href="{{ route('technical_publication.index') }}"
                                class="side-menu__item {{ request()->is('maintenance/technical_publication*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>file-document-outline</title>
                                    <path
                                        d="M6,2A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2H6M6,4H13V9H18V20H6V4M8,12V14H16V12H8M8,16V18H13V16H8Z" />
                                </svg>
                                <span class="side-menu__label">Technical Publication</span>
                            </a>
                        </li>
                    @endif
                    @if (Entrust::can('display_record'))
                        <li class="slide">
                            <a href="{{ route('technical_record.index') }}"
                                class="side-menu__item {{ request()->is('maintenance/technical_record*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>file-document</title>
                                    <path
                                        d="M13,9H18.5L13,3.5V9M6,2H14L20,8V20A2,2 0 0,1 18,22H6C4.89,22 4,21.1 4,20V4C4,2.89 4.89,2 6,2M15,18V16H6V18H15M18,14V12H6V14H18Z" />
                                </svg>
                                <span class="side-menu__label">Technical Record</span>
                            </a>
                        </li>
                    @endif
                @endif

                @if (isset($type) ? $type == 'readiness' : false)
                    @if (Entrust::can('display_maintenance'))
                        <li class="slide">
                            <a href="{{ route('aircrew_readiness.index') }}"
                                class="side-menu__item {{ request()->is('aircrew/aircrew_readiness*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>account-group</title>
                                    <path
                                        d="M12,5.5A3.5,3.5 0 0,1 15.5,9A3.5,3.5 0 0,1 12,12.5A3.5,3.5 0 0,1 8.5,9A3.5,3.5 0 0,1 12,5.5M5,8C5.56,8 6.08,8.15 6.53,8.42C6.38,9.85 6.8,11.27 7.66,12.38C7.16,13.34 6.16,14 5,14A3,3 0 0,1 2,11A3,3 0 0,1 5,8M19,8A3,3 0 0,1 22,11A3,3 0 0,1 19,14C17.84,14 16.84,13.34 16.34,12.38C17.2,11.27 17.62,9.85 17.47,8.42C17.92,8.15 18.44,8 19,8M5.5,18.25C5.5,16.18 8.41,14.5 12,14.5C15.59,14.5 18.5,16.18 18.5,18.25V20H5.5V18.25M0,20V18.5C0,17.11 1.89,15.94 4.45,15.6C3.86,16.28 3.5,17.22 3.5,18.25V20H0M24,20H20.5V18.25C20.5,17.22 20.14,16.28 19.55,15.6C22.11,15.94 24,17.11 24,18.5V20Z" />
                                </svg>
                                <span class="side-menu__label">Aircrew Readiness</span>
                            </a>
                        </li>
                    @endif
                    @if (Entrust::can('display_publication'))
                        <li class="slide">
                            <a href="{{ route('training.index') }}"
                                class="side-menu__item {{ request()->is('aircrew/training*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>run</title>
                                    <path
                                        d="M13.5,5.5C14.59,5.5 15.5,4.58 15.5,3.5C15.5,2.38 14.59,1.5 13.5,1.5C12.39,1.5 11.5,2.38 11.5,3.5C11.5,4.58 12.39,5.5 13.5,5.5M9.89,19.38L10.89,15L13,17V23H15V15.5L12.89,13.5L13.5,10.5C14.79,12 16.79,13 19,13V11C17.09,11 15.5,10 14.69,8.58L13.69,7C13.29,6.38 12.69,6 12,6C11.69,6 11.5,6.08 11.19,6.08L6,8.28V13H8V9.58L9.79,8.88L8.19,17L3.29,16L2.89,18L9.89,19.38Z" />
                                </svg>
                                <span class="side-menu__label">Training Scheduler</span>
                            </a>
                        </li>
                    @endif
                    @if (Entrust::can('display_record'))
                        <li class="slide">
                            <a href="{{ route('tasking.index') }}"
                                class="side-menu__item {{ request()->is('aircrew/tasking*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>walk</title>
                                    <path
                                        d="M14.12,10H19V8.2H15.38L13.38,4.87C13.08,4.37 12.54,4.03 11.92,4.03C11.74,4.03 11.58,4.06 11.42,4.11L6,5.8V11H7.8V7.33L9.91,6.67L6,22H7.8L10.67,13.89L13,17V22H14.8V15.59L12.31,11.05L13.04,8.18M14,3.8C15,3.8 15.8,3 15.8,2C15.8,1 15,0.2 14,0.2C13,0.2 12.2,1 12.2,2C12.2,3 13,3.8 14,3.8Z" />
                                </svg>
                                <span class="side-menu__label">Tasking Scheduler</span>
                            </a>
                        </li>
                    @endif
                @endif

                @if (isset($type) ? $type == 'landing_point' : false)
                    @permission('display_landing')
                        <li class="slide">
                            <a href="{{ route('landing.index') }}"
                                class="side-menu__item {{ request()->is('landing_points/landing*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon"viewBox="0 0 24 24">
                                    <title>map-marker-multiple</title>
                                    <path
                                        d="M14,11.5A2.5,2.5 0 0,0 16.5,9A2.5,2.5 0 0,0 14,6.5A2.5,2.5 0 0,0 11.5,9A2.5,2.5 0 0,0 14,11.5M14,2C17.86,2 21,5.13 21,9C21,14.25 14,22 14,22C14,22 7,14.25 7,9A7,7 0 0,1 14,2M5,9C5,13.5 10.08,19.66 11,20.81L10,22C10,22 3,14.25 3,9C3,5.83 5.11,3.15 8,2.29C6.16,3.94 5,6.33 5,9Z" />
                                </svg>
                                <span class="side-menu__label">Landing Point</span>
                            </a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('landing.gmap') }}"
                                class="side-menu__item {{ request()->is('landing_points/map') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>map</title>
                                    <path
                                        d="M15,19L9,16.89V5L15,7.11M20.5,3C20.44,3 20.39,3 20.34,3L15,5.1L9,3L3.36,4.9C3.15,4.97 3,5.15 3,5.38V20.5A0.5,0.5 0 0,0 3.5,21C3.55,21 3.61,21 3.66,20.97L9,18.9L15,21L20.64,19.1C20.85,19 21,18.85 21,18.62V3.5A0.5,0.5 0 0,0 20.5,3Z" />
                                </svg>
                                <span class="side-menu__label">Map</span>
                            </a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('landing.pdf.index') }}"
                                class="side-menu__item {{ request()->is('landing_points/pdf*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>library-books</title>
                                    <path
                                        d="M3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5H3M12,7H14V13H12V7M12,15H14V17H12V15Z" />
                                </svg>
                                <span class="side-menu__label">Document LP</span>
                            </a>
                        </li>
                    @endpermission
                @endif

                @if (isset($type) ? $type == 'pesawat' : false)
                    <li class="slide">
                        <a href="{{ route('dashboard.index') }}"
                            class="side-menu__item {{ request()->is('permohonan_pesawat') ? 'active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                <title>view-dashboard</title>
                                <path d="M13,3V9H21V3M13,21H21V11H13M3,21H11V15H3M3,13H11V3H3V13Z" />
                            </svg>
                            <span class="side-menu__label">Dashboard</span>
                        </a>
                    </li>
                    @if (Entrust::can('create_permohonan', true) || Entrust::can('papar_permohonan', true))
                        <li class="slide has-sub">
                            <a href="javascript:void(0);"
                                class="side-menu__item _expanded_ {{ (request()->is('permohonan_pesawat/permohonan*') ? 'active' : '') || (request()->is('permohonan_pesawat/permohonan*') ? 'active' : '') }}">
                                <svg xmlns="http://www.w3.org/2000/svg"  class="side-menu__icon" viewBox="0 0 24 24"><title>airplane-takeoff</title><path d="M2.5,19H21.5V21H2.5V19M22.07,9.64C21.86,8.84 21.03,8.36 20.23,8.58L14.92,10L8,3.57L6.09,4.08L10.23,11.25L5.26,12.58L3.29,11.04L1.84,11.43L3.66,14.59L4.43,15.92L6.03,15.5L11.34,14.07L15.69,12.91L21,11.5C21.81,11.26 22.28,10.44 22.07,9.64Z" /></svg>
                                <span class="side-menu__label">Permohonan Pesawat</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu child1 mega-menu">
                                @permission('create_permohonan')
                                    <li class="slide">
                                        <a href="{{ route('permohonan.create') }}"
                                            class="side-menu__item {{ request()->is('permohonan_pesawat/permohonan/create') ? 'active' : '' }}">Permohonan
                                            Baru</a>
                                    </li>
                                @endpermission
                                @permission('papar_permohonan')
                                    <li class="slide">
                                        <a href="{{ route('permohonan.index') }}"
                                            class="side-menu__item {{ request()->is('permohonan_pesawat/permohonan*') ? 'active' : '' }}">Senarai
                                            Permohonan</a>
                                    </li>
                                @endpermission
                            </ul>
                        </li>
                    @endif
                    @permission('papar_penugasan')
                        <li class="slide">
                            <a href="{{ route('penugasan_pesawat.index') }}"
                                class="side-menu__item {{ request()->is('permohonan_pesawat/penugasan_pesawat*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><title>airplane-clock</title><path d="M16 9C15.09 9 14.23 9.18 13.43 9.5L12.73 6.45L16.62 2.56C17.2 2 17.2 1.03 16.62 .44S15.08-.146 14.5 .44L10.61 4.33L1.41 2.21L0 3.62L7.43 7.5L3.54 11.4L1.06 11.05L0 12.11L3.18 13.87L4.95 17.06L6 16L5.66 13.5L9.55 9.63L10.57 11.59C9.59 12.79 9 14.33 9 16C9 19.87 12.13 23 16 23S23 19.87 23 16 19.87 9 16 9M16 21C13.24 21 11 18.76 11 16S13.24 11 16 11 21 13.24 21 16 18.76 21 16 21M16.5 16.25V12H15V17L18.61 19.16L19.36 17.94L16.5 16.25Z" /></svg>
                                <span class="side-menu__label">Penugasan Pesawat</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('papar_brief')
                        <li class="slide">
                            <a href="{{ route('mission_brief.index') }}"
                                class="side-menu__item {{ request()->is('permohonan_pesawat/mission_brief*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><title>file-document-multiple</title><path d="M4 4V22H20V24H4C2.9 24 2 23.1 2 22V4H4M15 7H20.5L15 1.5V7M8 0H16L22 6V18C22 19.11 21.11 20 20 20H8C6.89 20 6 19.1 6 18V2C6 .89 6.89 0 8 0M17 16V14H8V16H17M20 12V10H8V12H20Z" /></svg>
                                <span class="side-menu__label">Mission Brief</span>
                            </a>
                        </li>
                    @endpermission
                    @permission('maklumbalas')
                        <li class="slide">
                            <a href="{{ route('maklumbalas.index') }}"
                                class="side-menu__item {{ request()->is('permohonan_pesawat/maklumbalas') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><title>text-box-check</title><path d="M17,21L14.25,18L15.41,16.84L17,18.43L20.59,14.84L21.75,16.25M12.8,21H5C3.89,21 3,20.1 3,19V5C3,3.89 3.89,3 5,3H19A2,2 0 0,1 21,5V12.8C20.12,12.29 19.09,12 18,12L17,12.08V11H7V13H14.69C13.07,14.07 12,15.91 12,18C12,19.09 12.29,20.12 12.8,21M12,15H7V17H12M17,7H7V9H17" /></svg>
                                <span class="side-menu__label">Maklumbalas</span>
                            </a>
                        </li>
                    @endpermission
                    @if (Entrust::can('papar_laporan_udara', true) || Entrust::can('papar_laporan_darat', true))
                        <li class="slide has-sub">
                            <a href="javascript:void(0);"
                                class="side-menu__item _expanded_ {{ (request()->is('permohonan_pesawat/laporan_udara*') ? 'active' : '') || (request()->is('permohonan_pesawat/laporan_darat*') ? 'active' : '') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><title>file-document-edit-outline</title><path d="M8,12H16V14H8V12M10,20H6V4H13V9H18V12.1L20,10.1V8L14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H10V20M8,18H12.1L13,17.1V16H8V18M20.2,13C20.3,13 20.5,13.1 20.6,13.2L21.9,14.5C22.1,14.7 22.1,15.1 21.9,15.3L20.9,16.3L18.8,14.2L19.8,13.2C19.9,13.1 20,13 20.2,13M20.2,16.9L14.1,23H12V20.9L18.1,14.8L20.2,16.9Z" /></svg>
                                <span class="side-menu__label">Laporan Operasi</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu
                                child1 mega-menu">
                                @permission('papar_laporan_udara')
                                    <li class="slide">
                                        <a href="{{ route('laporan_udara.index') }}"
                                            class="side-menu__item {{ request()->is('permohonan_pesawat/laporan_udara') ? 'active' : '' }}">Udara</a>
                                    </li>
                                @endpermission
                                @permission('papar_laporan_darat')
                                    <li class="slide">
                                        <a href="{{ route('laporan_darat.index') }}"
                                            class="side-menu__item {{ request()->is('permohonan_pesawat/laporan_darat') ? 'active' : '' }}">Khas
                                            Udara</a>
                                    </li>
                                @endpermission
                            </ul>
                        </li>
                    @endif
                    @if (Entrust::can('laporan_jana', true) ||
                            Entrust::can('laporan_statistik', true) ||
                            Entrust::can('laporan_flying', true) ||
                            Entrust::can('laporan_sortie', true))
                        <li class="slide has-sub">
                            <a href="javascript:void(0);"
                                class="side-menu__item _expanded_ {{ (request()->is('permohonan_pesawat/laporan/jana*') ? 'active' : '') || (request()->is('permohonan_pesawat/laporan/statistik*') ? 'active' : '') || (request()->is('permohonan_pesawat/laporan/sortie*') ? 'active' : '') || (request()->is('permohonan_pesawat/laporan/flying*') ? 'active' : '') || (request()->is('permohonan_pesawat/laporan/flying_hour*') ? 'active' : '') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><title>file-document-edit</title><path d="M6,2C4.89,2 4,2.89 4,4V20A2,2 0 0,0 6,22H10V20.09L12.09,18H6V16H14.09L16.09,14H6V12H18.09L20,10.09V8L14,2H6M13,3.5L18.5,9H13V3.5M20.15,13C20,13 19.86,13.05 19.75,13.16L18.73,14.18L20.82,16.26L21.84,15.25C22.05,15.03 22.05,14.67 21.84,14.46L20.54,13.16C20.43,13.05 20.29,13 20.15,13M18.14,14.77L12,20.92V23H14.08L20.23,16.85L18.14,14.77Z" /></svg>
                                <span class="side-menu__label">Laporan</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu
                                child1 mega-menu">
                                @permission('laporan_jana')
                                    <li class="slide">
                                        <a href="{{ route('laporan.jana') }}"
                                            class="side-menu__item {{ request()->is('permohonan_pesawat/laporan/jana*') ? 'active' : '' }}">Jana</a>
                                    </li>
                                @endpermission
                                @permission('laporan_statistik')
                                    <li class="slide">
                                        <a href="{{ route('laporan.statistik') }}"
                                            class="side-menu__item {{ request()->is('permohonan_pesawat/laporan/statistik*') ? 'active' : '' }}">Statistik</a>
                                    </li>
                                @endpermission
                                @permission('laporan_sortie')
                                    <li class="slide">
                                        <a href="{{ route('laporan.sortie') }}"
                                            class="side-menu__item {{ request()->is('permohonan_pesawat/laporan/sortie*') ? 'active' : '' }}">Sortie</a>
                                    </li>
                                @endpermission
                                @permission('laporan_flying')
                                    <li class="slide">
                                        <a href="{{ route('laporan.fly') }}"
                                            class="side-menu__item {{ request()->is('permohonan_pesawat/laporan/flying') ? 'active' : '' }}">Flying
                                            Hours</a>
                                    </li>
                                @endpermission
                                @permission('laporan_flying')
                                    <li class="slide">
                                        <a href="{{ route('laporan.flying_hour') }}"
                                            class="side-menu__item {{ request()->is('permohonan_pesawat/laporan/flying_hour') ? 'active' : '' }}">Crew
                                            Flying Hours</a>
                                    </li>
                                @endpermission
                            </ul>
                        </li>
                    @endif
                @endif

                @if (isset($type) ? $type == 'admin' : false)
                    @permission('tetapan')
                        <li class="slide has-sub">
                            <a href="javascript:void(0);"
                                class="side-menu__item _expanded_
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
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm0 13a3 3 0 1 1 3-3 3 3 0 0 1-3 3zm2.75-7.17A5 5 0 0 0 13 7.1v-3a7.94 7.94 0 0 1 3.9 1.62zM11 7.1a5 5 0 0 0-1.75.73L7.1 5.69A7.94 7.94 0 0 1 11 4.07zM7.83 9.25A5 5 0 0 0 7.1 11h-3a7.94 7.94 0 0 1 1.59-3.9zM7.1 13a5 5 0 0 0 .73 1.75L5.69 16.9A7.94 7.94 0 0 1 4.07 13zm2.15 3.17a5 5 0 0 0 1.75.73v3a7.94 7.94 0 0 1-3.9-1.62zm3.75.73a5 5 0 0 0 1.75-.73l2.15 2.14a7.94 7.94 0 0 1-3.9 1.62zm3.17-2.15A5 5 0 0 0 16.9 13h3a7.94 7.94 0 0 1-1.62 3.9zM16.9 11a5 5 0 0 0-.73-1.75l2.14-2.15a7.94 7.94 0 0 1 1.62 3.9z">
                                    </path>
                                </svg>
                                <span class="side-menu__label">Tetapan</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu child1 mega-menu">
                                <li class="slide">
                                    <a href="{{ route('penugasan.index') }}"
                                        class="side-menu__item {{ request()->is('administration/penugasan') ? 'active' : '' }}">Penugasan</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('penugasan_kategori.index') }}"
                                        class="side-menu__item {{ request()->is('administration/penugasan_kategori') ? 'active' : '' }}">Penugasan
                                        Kategori</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('jawatan.index') }}"
                                        class="side-menu__item {{ request()->is('administration/jawatan') ? 'active' : '' }}">Jawatan</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('agensi.index') }}"
                                        class="side-menu__item {{ request()->is('administration/agensi') ? 'active' : '' }}">Agensi</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('gred.index') }}"
                                        class="side-menu__item {{ request()->is('administration/gred') ? 'active' : '' }}">Gred</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('pangkalan.index') }}"
                                        class="side-menu__item {{ request()->is('administration/pengkalan') ? 'active' : '' }}">Pangkalan</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('pesawat.index') }}"
                                        class="side-menu__item {{ request()->is('administration/pesawat') ? 'active' : '' }}">Pesawat</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('drones.index') }}"
                                        class="side-menu__item {{ request()->is('administration/drones') ? 'active' : '' }}">Drones</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('negeri.index') }}"
                                        class="side-menu__item {{ request()->is('administration/negeri') ? 'active' : '' }}">Negeri</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('daerah.index') }}"
                                        class="side-menu__item {{ request()->is('administration/daerah') ? 'active' : '' }}">Daerah</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('scheduler_maintenance.index') }}"
                                        class="side-menu__item {{ request()->is('administration/scheduler_maintenance') ? 'active' : '' }}">Scheduler
                                        Maintenance</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('calendar_maintenance.index') }}"
                                        class="side-menu__item {{ request()->is('administration/calendar_maintenance') ? 'active' : '' }}">Calendar
                                        Maintenance</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('kategori_pengguna.index') }}"
                                        class="side-menu__item {{ request()->is('administration/kategori_pengguna') ? 'active' : '' }}">Kategori
                                        Pengguna</a>
                                </li>
                            </ul>
                        </li>
                    @endpermission
                    @if (Entrust::can('user', true) || Entrust::can('roles', true))
                        <li class="slide has-sub">
                            <a href="javascript:void(0);"
                                class="side-menu__item {{ (request()->is('administration/users') ? 'active' : '') || (request()->is('administration/roles') ? 'active' : '') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>account</title>
                                    <path
                                        d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z" />
                                </svg>
                                <span class="side-menu__label">Pengguna</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu child1 mega-menu">
                                @permission('user')
                                    <li class="slide">
                                        <a href="{{ route('users.index') }}"
                                            class="side-menu__item {{ request()->is('administration/users') ? 'active' : '' }}">Senarai
                                            Pengguna</a>
                                    </li>
                                @endpermission
                                @permission('roles')
                                    <li class="slide">
                                        <a href="{{ route('roles.index') }}"
                                            class="side-menu__item {{ request()->is('administration/roles') ? 'active' : '' }}">Peranan
                                            & Akses</a>
                                    </li>
                                @endpermission
                            </ul>
                        </li>
                    @endif
                    @permission('administrator')
                        <li class="slide">
                            <a href="{{ route('activity_log.index') }}"
                                class="side-menu__item {{ request()->is('administration/activity_log') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                    <title>map</title>
                                    <path
                                        d="M15,19L9,16.89V5L15,7.11M20.5,3C20.44,3 20.39,3 20.34,3L15,5.1L9,3L3.36,4.9C3.15,4.97 3,5.15 3,5.38V20.5A0.5,0.5 0 0,0 3.5,21C3.55,21 3.61,21 3.66,20.97L9,18.9L15,21L20.64,19.1C20.85,19 21,18.85 21,18.62V3.5A0.5,0.5 0 0,0 20.5,3Z" />
                                </svg>
                                <span class="side-menu__label">Activity Log</span>
                            </a>
                        </li>
                    @endpermission
                @endif
            </ul>
            <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
                    width="24" height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg></div>
        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
