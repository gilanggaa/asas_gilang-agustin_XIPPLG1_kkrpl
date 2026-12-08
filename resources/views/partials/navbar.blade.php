<header class="nav-figma">
    {{-- Logo bulat = tombol menu akun (Ubah Password & Logout) --}}
    <div class="dropdown">
        <button class="logo-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ auth()->user()->name }}">
            <img src="{{ asset('images/guru-logo.svg') }}" alt="Logo">
        </button>
        <ul class="dropdown-menu shadow">
            <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->name }}</span></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('ubah_password') }}">Ubah Password</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <nav class="nav-menu">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('data_guru') }}" class="{{ request()->routeIs('data_guru') ? 'active' : '' }}">Data guru</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
    </nav>
</header>
