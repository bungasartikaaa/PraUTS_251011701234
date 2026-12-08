
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>@yield('title', 'Admin Panel') - Bento Kopi</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .admin-shell {
                min-height: 100vh;
                display: flex;
                background: #f4f6f3;
                color: #26382d;
            }

            .admin-sidebar {
                width: 250px;
                min-height: 100vh;
                background: #203d2d;
                color: white;
                padding: 25px 18px;
                flex-shrink: 0;
            }

            .admin-brand {
                font-size: 21px;
                font-weight: 800;
                padding: 5px 12px 25px;
                border-bottom: 1px solid #49604f;
            }

            .admin-user {
                padding: 22px 12px;
                border-bottom: 1px solid #49604f;
                margin-bottom: 20px;
            }

            .admin-user small {
                color: #c1d2c4;
            }

            .admin-nav a {
                display: block;
                color: #dce8df;
                text-decoration: none;
                padding: 12px 14px;
                margin-bottom: 7px;
                border-radius: 7px;
                transition: .2s;
            }

            .admin-nav a:hover,
            .admin-nav a.active {
                background: #3c6548;
                color: white;
            }

            .admin-main {
                flex: 1;
                min-width: 0;
            }

            .admin-topbar {
                height: 72px;
                background: white;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0 30px;
                border-bottom: 1px solid #e8ece8;
            }

            .admin-content {
                padding: 30px;
            }

            .admin-logout {
                background: #f1f5f1;
                color: #203d2d;
                border: none;
                padding: 9px 16px;
                border-radius: 7px;
                cursor: pointer;
            }

            @media (max-width: 768px) {
                .admin-shell {
                    display: block;
                }

                .admin-sidebar {
                    width: 100%;
                    min-height: auto;
                }

                .admin-nav {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 5px;
                }

                .admin-nav a {
                    margin: 0;
                }

                .admin-content {
                    padding: 18px;
                }

                .admin-topbar {
                    padding: 0 18px;
                }
            }
        </style>
    </head>

    <body>

    <div class="admin-shell">

        <aside class="admin-sidebar">

            <div class="admin-brand">
                BENTO KOPI
            </div>

            <div class="admin-user">
                <strong>{{ auth()->user()->name }}</strong>
                <br>
                <small>Administrator</small>
            </div>

            
<nav class="admin-nav">

    {{-- Dashboard --}}
    <a href="{{ route('admin.dashboard') }}"
    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    {{-- Profil Perusahaan --}}
<a href="{{ route('admin.profil-perusahaan.index') }}"
class="{{ request()->routeIs('admin.profil-perusahaan.*') ? 'active' : '' }}">
    Profil Perusahaan
</a>

    {{-- Data Artikel --}}
    <a href="{{ route('admin.artikels.index') }}"
    class="{{ request()->routeIs('admin.artikels.*') ? 'active' : '' }}">
        Data Artikel
    </a>

    {{-- Data Menu --}}
    <a href="{{ route('admin.menus.index') }}"
    class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
        Data Menu
    </a>

    {{-- Data Galeri --}}
<a href="{{ route('admin.galeris.index') }}"
class="{{ request()->routeIs('admin.galeris.*') ? 'active' : '' }}">
    Data Galeri
</a>

    {{-- Website --}}
    <a href="{{ route('home') }}">
        Lihat Website
    </a>

</nav>

        </aside>

        <div class="admin-main">

            <header class="admin-topbar">
                <strong>Admin Panel</strong>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-logout">
                        Logout
                    </button>
                </form>
            </header>

            <main class="admin-content">
                @yield('content')
            </main>

        </div>

    </div>

    </body>
    </html>
