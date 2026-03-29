<nav class="navbar navbar-expand-lg fixed-top py-3 border-bottom shadow-sm" id="navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold text-success fs-4" href="{{ url('/') }}">
            <img src="{{ asset('images/hero.png') }}" onerror="this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2240%22%20height%3D%2240%22%20viewBox%3D%220%200%2040%2040%22%3E%3Crect%20fill%3D%22%23198754%22%20width%3D%2240%22%20height%3D%2240%22%20rx%3D%228%22%2F%3E%3C%2Fsvg%3E'" alt="Logo" width="40" height="40" class="rounded me-2 object-fit-cover shadow-sm">
            DISTAN<span class="text-dark">JABAR</span>
        </a>
        <button class="navbar-toggler border-0 shadow-none bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Navigation Links -->
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-medium">
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->is('/') ? 'active fw-bold text-success' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->is('about') ? 'active fw-bold text-success' : '' }}" href="{{ url('/about') }}">Tentang Kami</a>
                </li>
            </ul>
            <div class="d-flex ms-lg-3 gap-2 mt-3 mt-lg-0">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-success rounded-pill px-4 fw-bold">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" style="box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4) !important;">Daftar Akun</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>
