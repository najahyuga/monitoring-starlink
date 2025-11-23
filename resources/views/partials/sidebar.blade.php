<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        @php
            $userAccess = session('user_access', []);
            $canUpdate = in_array('update', $userAccess);
            $canDelete = in_array('delete', $userAccess);
            $showActionColumn = $canUpdate || $canDelete;
        @endphp
        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('index') ? 'active' : 'collapsed' }}" href="{{ route('index') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <!-- End Dashboard Nav -->

        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('devices.*') ? 'active' : 'collapsed' }}" href="{{ route('devices.index') }}">
            <i class="bi bi-router-fill"></i>
                <span>Device Starlink</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('thirdPartyBill.*') ? 'active' : 'collapsed' }}" href="{{ route('thirdPartyBill.index') }}">
                <i class="bi bi-receipt"></i>
                <span>Billing Device Starlink</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('installationStarlink.*') ? 'active' : 'collapsed' }}" href="{{ route('installationStarlink.index') }}">
                <i class="bi bi-wrench-adjustable-circle"></i>
                <span>Installasi Starlink</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('view.export') ? 'active' : 'collapsed' }}" href="{{ route('view.export') }}">
                <i class="bi bi-save"></i>
                <span>Rekap Data Starlink</span>
            </a>
        </li>

        @if($showActionColumn)
            <li class="nav-item">
                <a class="nav-link {{ Request::routeIs('management.users.*') ? 'active' : 'collapsed' }}" href="{{ route('management.users') }}">
                    <i class="bi bi-person-add"></i>
                    <span>Management Akun Users</span>
                </a>
            </li>
        @endif
        <!-- sidebar dropdown -->
        {{-- <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#monitoring-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-router-fill"></i><span>Monitoring</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="monitoring-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                <a href="">
                    <i class="bi bi-circle"></i><span>Table Monitoring</span>
                </a>
                </li>
            </ul>
        </li> --}}
    </ul>
</aside>
<!-- End Sidebar-->
