<aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

    <div class="sidebar-wrapper">

        {{-- Logo --}}
        <div class="text-center py-4">

            <img src="{{ asset('images/logo-white.png') }}"
                 alt="ABSENSI.IQ"
                 class="img-fluid"
                 style="max-width:190px;">

        </div>

        <hr class="border-secondary my-2">

        <nav>

            <ul class="nav flex-column">

                {{-- Dashboard --}}
                <li class="nav-item mb-2">

                    <a href="{{ route('dashboard') }}"
                       class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-primary rounded' : '' }}">

                        <i class="nav-icon bi bi-speedometer2"></i>

                        <p>Dashboard</p>

                    </a>

                </li>

                {{-- MASTER DATA --}}
                <li class="nav-header text-uppercase text-secondary fw-bold mt-3">
                    Master Data
                </li>

                <li class="nav-item">

                    <a href="{{ route('departments.index') }}"
                       class="nav-link text-white {{ request()->routeIs('departments.*') ? 'active bg-primary rounded' : '' }}">

                        <i class="nav-icon bi bi-building"></i>

                        <p>Department</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('positions.index') }}"
                       class="nav-link text-white {{ request()->routeIs('positions.*') ? 'active bg-primary rounded' : '' }}">

                        <i class="nav-icon bi bi-briefcase"></i>

                        <p>Position</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link text-white">

                        <i class="nav-icon bi bi-clock"></i>

                        <p>Shift</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link text-white">

                        <i class="nav-icon bi bi-people"></i>

                        <p>Employee</p>

                    </a>

                </li>

                {{-- TRANSAKSI --}}
                <li class="nav-header text-uppercase text-secondary fw-bold mt-3">
                    Transaksi
                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link text-white">

                        <i class="nav-icon bi bi-fingerprint"></i>

                        <p>Absensi</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link text-white">

                        <i class="nav-icon bi bi-calendar-check"></i>

                        <p>Izin / Cuti</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link text-white">

                        <i class="nav-icon bi bi-clock-history"></i>

                        <p>Lembur</p>

                    </a>

                </li>

                {{-- LAPORAN --}}
                <li class="nav-header text-uppercase text-secondary fw-bold mt-3">
                    Laporan
                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link text-white">

                        <i class="nav-icon bi bi-file-earmark-bar-graph"></i>

                        <p>Laporan Absensi</p>

                    </a>

                </li>

                {{-- PENGATURAN --}}
                <li class="nav-header text-uppercase text-secondary fw-bold mt-3">
                    Pengaturan
                </li>

                <li class="nav-item">

                    <a href="{{ route('profile.edit') }}"
                       class="nav-link text-white {{ request()->routeIs('profile.*') ? 'active bg-primary rounded' : '' }}">

                        <i class="nav-icon bi bi-person-circle"></i>

                        <p>Profil</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>