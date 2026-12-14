<header class="public-header">
    <div class="public-navbar">
        <a href="{{ url('/') }}" class="public-logo">
            KueKampus<span>.id</span>
        </a>

        <nav class="public-nav">
            <a href="{{ url('/') }}"
                class="{{ request()->is('/') ? 'active' : '' }}">
                Beranda
            </a>

            <a href="{{ route('produk.index') }}"
                class="{{ request()->routeIs('produk.index', 'produk.kategori') ? 'active' : '' }}">
                Produk
            </a>

            <a href="{{ route('kategori.index') }}"
                class="{{ request()->routeIs('kategori.index') ? 'active' : '' }}">
                Kategori
            </a>

            <a href="{{ route('tentang-kami') }}"
                class="{{ request()->routeIs('tentang-kami') ? 'active' : '' }}">
                Tentang Kami
            </a>

            @auth
            @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard Admin
            </a>
            @else
            <a href="{{ route('cart.index') }}"
                class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">
                Keranjang
            </a>

            <a href="{{ route('profile.edit') }}"
                class="profile-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                title="Profil Saya">
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="21" height="21" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M5 21a7 7 0 0 1 14 0" />
                </svg>
                <span>{{ auth()->user()->name }}</span>
            </a>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="nav-logout">
                    Logout
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" class="nav-login">
                Login
            </a>
            @endauth
        </nav>
    </div>
</header>

<style>
    .public-header {
        position: sticky;
        top: 0;
        z-index: 100;
        width: 100%;
        background: #ffffff;
        border-bottom: 1px solid #eadbd0;
    }

    .public-navbar {
        max-width: 1200px;
        margin: auto;
        padding: 17px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
    }

    .public-logo {
        color: #49352b;
        font-size: 25px;
        font-weight: 700;
        letter-spacing: -1px;
        white-space: nowrap;
        text-decoration: none;
    }

    .public-logo span {
        color: #c98f69;
    }

    .public-nav {
        display: flex;
        align-items: center;
        gap: 25px;
        flex-wrap: wrap;
    }

    .public-nav a {
        color: #49352b;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s;
    }

    .public-nav a:hover,
    .public-nav a.active {
        color: #c98f69;
    }

    .public-nav .nav-login {
        background: #75452e;
        color: #ffffff;
        padding: 10px 19px;
        border-radius: 5px;
    }

    .public-nav .nav-login:hover {
        background: #49352b;
        color: #ffffff;
    }

    .public-nav .profile-link {
        display: flex;
        align-items: center;
    }

    @media (max-width: 700px) {
        .public-navbar {
            flex-direction: column;
            gap: 15px;
            padding: 15px 18px;
        }

        .public-nav {
            justify-content: center;
            gap: 13px 18px;
        }

        .public-nav a {
            font-size: 13px;
        }
    }

    .public-nav .profile-link {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .logout-form {
        margin: 0;
    }

    .public-nav .nav-logout {
        border: none;
        background: #75452e;
        color: #ffffff;
        padding: 10px 17px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .public-nav .nav-logout:hover {
        background: #49352b;
    }
</style>