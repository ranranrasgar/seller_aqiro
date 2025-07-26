<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky py-4 px-3 sidebar-sticky">
        <ul class="nav flex-column h-100">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                    <i class="bi-house-fill me-2"></i>
                    Dasbor
                </a>

            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('absensi.index') ? 'active' : '' }}"
                    href="{{ route('absensi.index') }}">
                    <i class="bi-wallet me-2"></i>
                    Absensi
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pelaporan.index') ? 'active' : '' }}"
                    href="{{ route('pelaporan.index') }}">
                    <i class="bi-person me-2"></i>
                    Pelaporan
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('karyawan.penggajian.index') ? 'active' : '' }}"
                    href="{{ route('karyawan.penggajian.index') }}">
                    <i class="bi-question-circle me-2"></i>
                    Slip Gaji
                </a>
            </li>

            <li class="nav-item featured-box mt-lg-5 mt-4 mb-4">
                <img src="{{ asset('fe/images/credit-card.png') }}" class="img-fluid" alt="">
                <a class="btn custom-btn" href="{{ route('absensi.index') }}">+ Absensi</a>
            </li>

            <li class="nav-item border-top mt-auto pt-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link p-0 text-start">
                        <i class="bi-box-arrow-left me-2"></i>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>
