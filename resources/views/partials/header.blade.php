
<header>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm"
         style="background-color: #176B45; min-height: 75px;">

        <div class="container-fluid px-4 px-lg-5">

            {{-- Logo Bento Kopi --}}
            <a class="navbar-brand d-flex align-items-center gap-2 me-auto"
               href="{{ route('home') }}">

                <img src="{{ asset('images/Bento-Kopi-01.jpg') }}"
                     alt="Logo Bento Kopi"
                     class="rounded-circle"
                     style="width: 48px; height: 48px; object-fit: cover;">

                <span class="text-white fw-bold">
                    Bento Kopi
                    <small class="d-block fw-normal"
                           style="font-size: 10px; letter-spacing: 2px;">
                        COFFEE &amp; SPACE
                    </small>
                </span>

            </a>

            {{-- Tombol navigasi HP --}}
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarBento"
                    aria-controls="navbarBento"
                    aria-expanded="false"
                    aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Navigasi --}}
            <div class="collapse navbar-collapse" id="navbarBento">

                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3 py-2 py-lg-0">

                    <a class="nav-link text-white fw-medium"
                       href="{{ route('home') }}">
                        Home
                    </a>

                    <a class="nav-link text-white fw-medium"
                       href="{{ route('profile') }}">
                        Profile
                    </a>

                    <a class="nav-link text-white fw-medium"
                       href="{{ route('menus.index') }}">
                        Menu
                    </a>

                    <a class="nav-link text-white fw-medium"
                       href="{{ route('contact') }}">
                        Contact
                    </a>

                    <a class="nav-link text-white fw-medium"
                       href="{{ url('artikel') }}">
                        Artikel
                    </a>

                     <a class="nav-link text-white fw-medium"
                       href="{{ route('admin.menus.index') }}">
                        Admin
                    </a>

                </div>
            </div>

        </div>
    </nav>
</header>
