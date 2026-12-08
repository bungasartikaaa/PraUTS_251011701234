
@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- HERO SECTION --}}
<section class="rounded-4 overflow-hidden mb-5"
         style="background: linear-gradient(135deg, #E8F2E8, #F8FBF6);">

    <div class="row align-items-center g-0 p-4 p-lg-5">

        {{-- Teks utama --}}
        <div class="col-lg-6 py-4 pe-lg-5">

            <span class="badge rounded-pill px-3 py-2 mb-3"
                  style="background-color: #D3E8D7; color: #176B45;">
                WELCOME TO BENTO KOPI
            </span>

            <h1 class="fw-bold mb-4"
                style="font-size: clamp(2.2rem, 5vw, 3.5rem);
                       line-height: 1.2; color: #203D2D;">
                Temukan Cerita
                <span style="color: #176B45;">di Setiap</span>
                Cangkir.
            </h1>

            <p class="text-secondary mb-4"
               style="font-size: 16px; line-height: 1.9;">
                Tempat nongkrong nyaman untuk menikmati kopi,
                makanan favorit, dan menghabiskan waktu bersama
                orang-orang terdekat.
            </p>

            <div class="d-flex flex-wrap gap-3">

                <a href="{{ route('menus.index') }}"
                   class="btn btn-success rounded-pill px-4 py-3 fw-semibold"
                   style="background-color: #176B45; border-color: #176B45;">
                    Jelajahi Menu
                </a>

                <a href="{{ route('profile') }}"
                   class="btn rounded-pill px-4 py-3 fw-semibold"
                   style="color: #176B45; border: 1px solid #176B45;">
                    Tentang Kami
                </a>

            </div>

            <div class="d-flex flex-wrap gap-4 mt-5">

                <div>
                    <h5 class="fw-bold mb-1" style="color: #176B45;">
                        Coffee
                    </h5>
                    <small class="text-secondary">Teman setiap hari</small>
                </div>

                <div>
                    <h5 class="fw-bold mb-1" style="color: #176B45;">
                        Food
                    </h5>
                    <small class="text-secondary">Favorit untuk dinikmati</small>
                </div>

                <div>
                    <h5 class="fw-bold mb-1" style="color: #176B45;">
                        Good Vibes
                    </h5>
                    <small class="text-secondary">Nyaman untuk bersama</small>
                </div>

            </div>
        </div>

        {{-- TEMPAT GAMBAR --}}
        <div class="col-lg-6 p-3 p-lg-4">

            <div class="rounded-4 overflow-hidden shadow-sm bg-white"
                 style="min-height: 320px;">

                <img
                    src="{{ asset('images/home-img.jpg') }}"
                    alt="Suasana Bento Kopi"
                    class="w-100"
                    style="height: 360px; object-fit: cover;"
                    onerror="this.style.display='none';">

                <div class="text-center p-4"
                     style="background-color: #FFFFFF;">
                    <p class="fw-semibold mb-1" style="color: #176B45;">
                        Your Daily Place to Unwind
                    </p>
                    <small class="text-secondary">
                        Good coffee, good food, good moments.
                    </small>
                </div>

            </div>

        </div>

    </div>
</section>


{{-- JAM OPERASIONAL --}}
<section class="mb-5">

    <div class="d-flex flex-wrap align-items-center
                justify-content-between gap-3 rounded-4 p-4"
         style="background-color: #F4F8F3;">

        <div class="d-flex align-items-center gap-3">

            <div class="d-flex align-items-center
                        justify-content-center rounded-circle"
                 style="width: 48px; height: 48px;
                        background-color: #E8F2E8;
                        font-size: 22px;">
                🕒
            </div>

            <div>
                <h6 class="fw-bold mb-1"
                    style="color: #203D2D;">
                    Jam Operasional
                </h6>

                <small class="text-secondary">
                    Senin - Minggu
                </small>
            </div>

        </div>

        <div class="text-md-end">
            <h5 class="fw-bold mb-1"
                style="color: #176B45;">
                08.00 - 00.00 WIB
            </h5>

            <small class="text-secondary">
                Buka setiap hari
            </small>
        </div>

    </div>

</section>


{{-- BAGIAN KEUNGGULAN --}}
<section class="py-4 mb-4">

    <div class="text-center mb-5">
        <span class="text-uppercase fw-semibold"
              style="font-size: 12px; letter-spacing: 3px; color: #176B45;">
            Why Bento Kopi?
        </span>

        <h2 class="fw-bold mt-2" style="color: #203D2D;">
            Lebih dari Sekadar Ngopi
        </h2>

        <p class="text-secondary mt-3">
            Tempat untuk menikmati hal sederhana dengan cara yang istimewa.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4">
                <div class="rounded-3 d-flex align-items-center
                            justify-content-center mb-3"
                     style="width: 55px; height: 55px;
                            background-color: #E8F2E8; color: #176B45;
                            font-size: 25px;">
                    ☕
                </div>

                <h5 class="fw-bold" style="color: #203D2D;">
                    Pilihan Menu
                </h5>

                <p class="text-secondary mb-0">
                    Temukan pilihan minuman dan makanan untuk menemani
                    aktivitas dan waktu santaimu.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4">
                <div class="rounded-3 d-flex align-items-center
                            justify-content-center mb-3"
                     style="width: 55px; height: 55px;
                            background-color: #E8F2E8; color: #176B45;
                            font-size: 25px;">
                    ✦
                </div>

                <h5 class="fw-bold" style="color: #203D2D;">
                    Suasana Nyaman
                </h5>

                <p class="text-secondary mb-0">
                    Nikmati waktu untuk bersantai, mengobrol, atau
                    menyelesaikan aktivitas bersama teman.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4">
                <div class="rounded-3 d-flex align-items-center
                            justify-content-center mb-3"
                     style="width: 55px; height: 55px;
                            background-color: #E8F2E8; color: #176B45;
                            font-size: 25px;">
                    ♡
                </div>

                <h5 class="fw-bold" style="color: #203D2D;">
                    Momen Bersama
                </h5>

                <p class="text-secondary mb-0">
                    Jadikan setiap kunjungan sebagai bagian dari
                    cerita dan momen berharga.
                </p>
            </div>
        </div>

    </div>

</section>

{{-- ARTIKEL TERBARU --}}
<section class="py-5 mb-4">

    <div class="d-flex justify-content-between align-items-end
                flex-wrap gap-3 mb-4">

        <div>
            <span class="text-uppercase fw-semibold"
                  style="font-size: 12px; letter-spacing: 3px;
                         color: #176B45;">
                Latest Articles
            </span>

            <h2 class="fw-bold mt-2 mb-2"
                style="color: #203D2D;">
                Cerita Terbaru Bento Kopi
            </h2>

            <p class="text-secondary mb-0">
                Temukan informasi, cerita, dan kabar terbaru dari Bento Kopi.
            </p>
        </div>

        <a href="{{ route('artikels.index') }}"
           class="btn rounded-pill px-4 fw-semibold"
           style="color: #176B45; border: 1px solid #176B45;">
            Lihat Semua Artikel →
        </a>

    </div>

    <div class="row g-4">

        @forelse($artikels as $artikel)

            <div class="col-md-6 col-lg-4">

                <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden">

                    {{-- GAMBAR ARTIKEL --}}
                    @if($artikel->gambar &&
                        file_exists(public_path('images/' . $artikel->gambar)))

                        <img
                            src="{{ asset('images/' . $artikel->gambar) }}"
                            alt="{{ $artikel->judul }}"
                            class="w-100"
                            style="height: 220px; object-fit: cover;">

                    @else

                        <div class="d-flex align-items-center
                                    justify-content-center"
                             style="height: 220px;
                                    background-color: #E8F2E8;
                                    color: #176B45;
                                    font-size: 45px;">
                            ☕
                        </div>

                    @endif

                    <div class="card-body p-4 d-flex flex-column">

                        {{-- KATEGORI --}}
                        @if($artikel->kategori)
                            <span class="badge rounded-pill align-self-start
                                         px-3 py-2 mb-3"
                                  style="background-color: #E8F2E8;
                                         color: #176B45;">
                                {{ $artikel->kategori }}
                            </span>
                        @endif

                        {{-- JUDUL --}}
                        <h5 class="fw-bold mb-3"
                            style="color: #203D2D;">
                            {{ $artikel->judul }}
                        </h5>

                        {{-- RINGKASAN --}}
                        <p class="text-secondary mb-4">
                            {{ \Illuminate\Support\Str::limit(
                                strip_tags($artikel->isi), 110
                            ) }}
                        </p>

                        {{-- TOMBOL DETAIL --}}
                        <div class="mt-auto">

                            <a href="{{ route('artikels.show', $artikel->slug) }}"
                               class="text-decoration-none fw-semibold"
                               style="color: #176B45;">
                                Baca Selengkapnya →
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="text-center rounded-4 p-5"
                     style="background-color: #F4F8F3;">

                    <h5 class="fw-bold"
                        style="color: #203D2D;">
                        Belum Ada Artikel
                    </h5>

                    <p class="text-secondary mb-0">
                        Artikel terbaru Bento Kopi akan ditampilkan di sini.
                    </p>

                </div>
            </div>

        @endforelse

    </div>

</section>

{{-- AJAKAN MELIHAT MENU --}}
<section class="rounded-4 p-4 p-lg-5 text-center my-5"
         style="background-color: #176B45;">

    <h2 class="fw-bold text-white mb-3">
        Temukan Menu Favoritmu
    </h2>

    <p class="text-white mb-4">
        Jelajahi pilihan menu Bento Kopi dan temukan teman santaimu.
    </p>

    <a href="{{ route('menus.index') }}"
       class="btn btn-light rounded-pill px-4 py-3 fw-semibold"
       style="color: #176B45;">
        Lihat Semua Menu
    </a>

</section>

@endsection
