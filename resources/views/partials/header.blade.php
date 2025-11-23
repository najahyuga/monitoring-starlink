
<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('index') }}" class="logo d-flex align-items-center">
            <img src="{{ asset('assets/img/logofibernet.png') }}" alt="fibernet" width="50%" />
            {{-- <span class="d-none d-lg-block">FIBERNET</span> --}}
        </a>
        <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
    <!-- End Logo -->

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">
            <li class="nav-item dropdown pe-3">
                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    {{-- <img src="{{ asset('assets/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle"/> --}}
                    {{-- <span class="d-none d-md-block dropdown-toggle ps-2">K. Anderson</span> --}}
                    @if (Auth::check())
                        <span class="d-none d-md-block dropdown-toggle ps-2">
                            {{ Str::title(Auth::user()->username) }}
                        </span>
                    @else
                        <span class="d-none d-md-block dropdown-toggle ps-2">
                            Guest
                        </span>
                    @endif
                </a><!-- End Profile Iamge Icon -->

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li class="dropdown-header">
                        <h6>{{ Str::title(Auth::user()->username) }}</h6>
                        {{-- <span>{{ optional(Auth::user())->roles ?? 'Guest' }}</span> --}}
                        @php
                            // Ambil daftar role yang diizinkan dari .env
                            $allowedRoles = explode(',', env('ALLOWEDROLES'));

                            // Ambil role user dan ubah jadi array
                            $rawRoles = optional(Auth::user())->roles ?? '';
                            $cleanRoles = str_replace(['{', '}'], '', $rawRoles); // hilangkan kurung kurawal
                            $userRoles = array_map('trim', explode(',', $cleanRoles)); // pecah jadi array

                            // Ambil role pertama yang cocok
                            $matchingRole = collect($userRoles)->first(function($role) use ($allowedRoles) {
                                return in_array($role, $allowedRoles);
                            });

                            $displayRole = $matchingRole ?? 'Guest';
                        @endphp

                        <span>{{ $displayRole }}</span>
                    </li>

                    <li>
                        <hr class="dropdown-divider" />
                    </li>

                    <li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        <button type="button" class="dropdown-item d-flex align-items-center" onclick="confirmLogout()">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Sign Out</span>
                        </button>
                    </li>
                </ul>

                <!-- End Profile Dropdown Items -->
            </li>
            <!-- End Profile Nav -->
        </ul>
    </nav>
    <!-- End Icons Navigation -->
</header>
<!-- End Header -->
