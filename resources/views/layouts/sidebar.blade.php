<aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

    <div class="sidebar-wrapper">

        {{-- =========================================
            LOGO
        ========================================== --}}
        <div class="text-center py-4">

            <img src="{{ asset('images/logo-white.png') }}"
                alt="ABSENSIIQ"
                class="img-fluid"
                style="max-width:190px;">

        </div>

        <hr class="border-secondary my-2">

        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-lte-toggle="treeview"
                role="menu">

                {{-- =========================================
                    DASHBOARD
                ========================================== --}}
                <li class="nav-item">

                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-primary' : '' }}">

                        <i class="nav-icon bi bi-speedometer2"></i>

                        <p>Dashboard</p>

                    </a>

                </li>

                {{-- =========================================
                    ORGANIZATION
                ========================================== --}}
                <li class="nav-header">
                    ORGANIZATION
                </li>

                <li class="nav-item">

                    <a href="{{ route('companies.index') }}"
                        class="nav-link {{ request()->routeIs('companies.*') ? 'active bg-primary' : '' }}">

                        <i class="nav-icon bi bi-buildings"></i>

                        <p>Company</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('departments.index') }}"
                        class="nav-link {{ request()->routeIs('departments.*') ? 'active bg-primary' : '' }}">

                        <i class="nav-icon bi bi-building"></i>

                        <p>Department</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('positions.index') }}"
                        class="nav-link {{ request()->routeIs('positions.*') ? 'active bg-primary' : '' }}">

                        <i class="nav-icon bi bi-briefcase"></i>

                        <p>Position</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-clock-history"></i>

                        <p>
                            Shift
                            <span class="badge bg-warning float-end">
                                Soon
                            </span>
                        </p>

                    </a>

                </li>

                {{-- =========================================
                    HUMAN RESOURCE
                ========================================== --}}
                <li class="nav-header">
                    HUMAN RESOURCE
                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-people"></i>

                        <p>
                            Employee
                            <span class="badge bg-warning float-end">
                                Soon
                            </span>
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-camera"></i>

                        <p>
                            Face Recognition
                            <span class="badge bg-info float-end">
                                AI
                            </span>
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-fingerprint"></i>

                        <p>
                            Attendance
                            <span class="badge bg-warning float-end">
                                Soon
                            </span>
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-calendar-check"></i>

                        <p>
                            Leave
                            <span class="badge bg-warning float-end">
                                Soon
                            </span>
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-clock"></i>

                        <p>
                            Overtime
                            <span class="badge bg-warning float-end">
                                Soon
                            </span>
                        </p>

                    </a>

                </li>

                {{-- =========================================
                    REPORT
                ========================================== --}}
                <li class="nav-header">
                    REPORT
                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-file-earmark-bar-graph"></i>

                        <p>
                            Attendance Report
                            <span class="badge bg-warning float-end">
                                Soon
                            </span>
                        </p>

                    </a>

                </li>

                {{-- =========================================
                    SYSTEM
                ========================================== --}}
                <li class="nav-header">
                    SYSTEM
                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-person-gear"></i>

                        <p>
                            Users
                            <span class="badge bg-warning float-end">
                                Soon
                            </span>
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-shield-lock"></i>

                        <p>
                            Roles
                            <span class="badge bg-warning float-end">
                                Soon
                            </span>
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                        onclick="return false;"
                        class="nav-link">

                        <i class="nav-icon bi bi-key"></i>

                        <p>
                            Permissions
                            <span class="badge bg-warning float-end">
                                Soon
                            </span>
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('profile.edit') }}"
                        class="nav-link {{ request()->routeIs('profile.*') ? 'active bg-primary' : '' }}">

                        <i class="nav-icon bi bi-person-circle"></i>

                        <p>Profile</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>