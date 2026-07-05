<nav class="app-header navbar navbar-expand bg-white shadow-sm">

    <!-- Left Navbar -->
    <ul class="navbar-nav">

        <li class="nav-item">

            <a class="nav-link"
               data-lte-toggle="sidebar"
               href="#">

                <i class="bi bi-list fs-3"></i>

            </a>

        </li>

        <li class="nav-item ms-2">

            <img src="{{ asset('images/logo.png') }}"
                 width="38"
                 class="me-2">

        </li>

        <li class="nav-item d-flex align-items-center">

            <span class="fw-bold fs-4 text-primary">

                ABSENSI.IQ

            </span>

        </li>

    </ul>

    <!-- Right Navbar -->
    <ul class="navbar-nav ms-auto align-items-center">

        <!-- Search -->
        <li class="nav-item me-4">

            <div class="input-group">

                <input
                    class="form-control"
                    type="search"
                    placeholder="Cari menu...">

                <button class="btn btn-primary">

                    <i class="bi bi-search"></i>

                </button>

            </div>

        </li>

        <!-- Notification -->
        <li class="nav-item me-3">

            <a class="nav-link position-relative"
               href="#">

                <i class="bi bi-bell fs-4"></i>

                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                    3

                </span>

            </a>

        </li>

        <!-- Fullscreen -->
        <li class="nav-item me-3">

            <a class="nav-link"
               href="#">

                <i class="bi bi-arrows-fullscreen fs-5"></i>

            </a>

        </li>

        <!-- User -->
        <li class="nav-item dropdown">

            <a class="nav-link dropdown-toggle d-flex align-items-center"
               data-bs-toggle="dropdown"
               href="#">

                <img src="{{ asset('images/avatar.png') }}"
                     class="rounded-circle shadow"
                     width="42"
                     height="42">

                <div class="ms-2 text-start">

                    <div class="fw-bold">

                        {{ Auth::user()->name }}

                    </div>

                    <small class="text-muted">

                        Administrator

                    </small>

                </div>

            </a>

            <div class="dropdown-menu dropdown-menu-end shadow">

                <a href="{{ route('profile.edit') }}"
                   class="dropdown-item">

                    <i class="bi bi-person me-2"></i>

                    Profil Saya

                </a>

                <a href="#"
                   class="dropdown-item">

                    <i class="bi bi-key me-2"></i>

                    Ubah Password

                </a>

                <a href="#"
                   class="dropdown-item">

                    <i class="bi bi-gear me-2"></i>

                    Pengaturan

                </a>

                <div class="dropdown-divider"></div>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button class="dropdown-item text-danger">

                        <i class="bi bi-box-arrow-right me-2"></i>

                        Logout

                    </button>

                </form>

            </div>

        </li>

    </ul>

</nav>