<header class="app-header">

    <!-- Start::main-header-container -->
    <div class="main-header-container container-fluid">

        <!-- Start::header-content-left -->
        <div class="header-content-left">

            <!-- Start::header-element -->
            <div class="header-element">
                <div class="horizontal-logo">
                    <a href="{{ route('dashboard') }}" class="header-logo">
                        {{-- <span class="tw-hidden">Sistem eUdara</span> --}}
                    </a>
                </div>
            </div>
            <!-- End::header-element -->

            <!-- Start::header-element -->
            <div class="header-element">
                <!-- Start::header-link -->
                <a aria-label="Hide Sidebar" class="sidemenu-toggle header-link animated-arrow hor-toggle horizontal-navtoggle" data-bs-toggle="sidebar" href="javascript:void(0);"><span></span></a>
                <!-- End::header-link -->
            </div>
            <!-- End::header-element -->
        </div>
        <!-- End::header-content-left -->

        <div class="header-content-center tw-justify-center tw-items-center tw-flex">
            <span class="show-md-down">Sistem eUdara</span>
        </div>

        <!-- Start::header-content-right -->
        <div class="header-content-right">
            <!-- Start::header-element -->
            <div class="header-element header-theme-mode">
                <!-- Start::header-link|layout-setting -->
                <a href="javascript:void(0);" class="header-link layout-setting">
                    <span class="light-layout">
                        <!-- Start::header-link-icon -->
                    <i class="bx bx-moon header-link-icon"></i>
                        <!-- End::header-link-icon -->
                    </span>
                    <span class="dark-layout">
                        <!-- Start::header-link-icon -->
                    <i class="bx bx-sun header-link-icon"></i>
                        <!-- End::header-link-icon -->
                    </span>
                </a>
                <!-- End::header-link|layout-setting -->
            </div>
            <!-- End::header-element -->

            <!-- Start::header-element -->
            <div class="header-element">
                <!-- Start::header-link|dropdown-toggle -->
                <a href="javascript:void(0);" class="header-link dropdown-toggle" id="mainHeaderProfile" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                    <div>
                        <div class="me-sm-2 me-0">
                            <img src="{{ '/storage' . auth()->user()->profile_path }}" alt="img" class="rounded-circle tw-bg-white tw-w-8 tw-h-8">
                        </div>
                    </div>
                </a>
                @php
                    $user = Auth::user();
                @endphp
                <!-- End::header-link|dropdown-toggle -->
                <div class="main-header-dropdown dropdown-menu pt-0 overflow-hidden header-profile-dropdown  border-transparent dropdown-menu-end" aria-labelledby="mainHeaderProfile">
                    <div class="main-header-profile header-img p-3 border-bottom text-center">
                        <p class="fw-semibold mb-0 lh-1 fs-16">{{ $user->nama }}</p>
                        <span class="op-7 fw-normal d-block fs-11">
                            @foreach ($user->roles as $index => $role)
                                {{ ($index > 0? ', ' : '') . $role->display_name }}
                            @endforeach
                        </span>
                    </div>
                    <a class="dropdown-item d-flex" href="{{ route('profil.index')}}"><i class="fe fe-user fs-18 me-2 op-7"></i>My Profile</a>
                    <a class="dropdown-item d-flex" href="{{ route('profil.password') }}"><i class="fe fe-edit fs-18 me-2 op-7"></i>Change Password</a>
                    <a class="dropdown-item d-flex btn-logout" href="./index.php"><i class="fe fe-log-out fs-18 me-2 op-7"></i>Sign Out</a>
                </div>
            </div>
            <!-- End::header-element -->
            <!-- Start::header-element -->
            {{-- <div class="header-element">
                <!-- Start::header-link|switcher-icon -->
                <a href="javascript:void(0);" class="header-link switcher-icon" data-bs-toggle="offcanvas" data-bs-target="#switcher-canvas">
                    <i class="bx bx-cog header-link-icon"></i>
                </a>
                <!-- End::header-link|switcher-icon -->
            </div> --}}
            <!-- End::header-element -->

        </div>
        <!-- End::header-content-right -->

    </div>
    <!-- End::main-header-container -->

</header>
