@extends('layouts.app')

@section('title', 'Contact')

@section('content')

{{-- Header --}}
<div class="text-center mb-5">
    <p class="fw-semibold mb-2"
       style="color: #176B45; letter-spacing: 2px;">
        GET IN TOUCH
    </p>

    <h1 class="fw-bold mb-3" style="color: #26382D;">
        Hubungi Kami
    </h1>

    <p class="text-secondary mx-auto" style="max-width: 600px;">
        Punya pertanyaan tentang menu atau layanan kami?
        Hubungi Bento Kopi melalui informasi di bawah ini.
    </p>
</div>

{{-- Kartu kontak --}}
<div class="row justify-content-center g-4 mb-5">

    <div class="col-md-6 col-lg-5">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 p-lg-5">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="d-flex align-items-center justify-content-center rounded-circle"
                     style="width: 60px; height: 60px; background-color: #E8F3EA;">
                    <span style="font-size: 28px;">☕</span>
                </div>

                <div>
                    <h4 class="fw-bold mb-1" style="color: #176B45;">
                        Bento Kopi
                    </h4>
                    <p class="text-secondary small mb-0">
                        Coffee &amp; Space
                    </p>
                </div>
            </div>

            <hr style="border-color: #DCE7DD;">

            <div class="mb-4">
                <p class="fw-semibold mb-1">Nama Usaha</p>
                <p class="text-secondary mb-0">Bento Kopi</p>
            </div>

            <div class="mb-4">
                <p class="fw-semibold mb-1">Instagram</p>
                <p class="text-secondary mb-0">@bentokopi</p>
            </div>

            <a href="https://www.instagram.com/bentokopi.idn?utm_source=ig_web_button_share_sheet&cplk=ZDNlZDc0MzIxNw=="
               target="_blank"
               rel="noopener noreferrer"
               class="btn rounded-pill px-4 py-2 fw-semibold text-white mt-auto"
               style="background-color: #176B45;">
                Kunjungi Instagram
            </a>
        </div>
    </div>

    <div class="col-md-6 col-lg-5">
        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="p-4 p-lg-5"
                 style="background-color: #176B45; color: white;">
                <p class="small fw-semibold mb-2"
                   style="letter-spacing: 2px;">
                    COFFEE • FOOD • GOOD VIBES
                </p>

                <h3 class="fw-bold mb-3">
                    Your Daily Place to Unwind
                </h3>

                <p class="mb-0" style="line-height: 1.8;">
                    Nikmati kopi, makanan, dan waktu santai
                    bersama orang-orang terdekat di Bento Kopi.
                </p>
            </div>

            <div class="p-4 p-lg-5">
                <h5 class="fw-bold mb-3" style="color: #26382D;">
                    Kami Siap Menyambutmu
                </h5>

                <p class="text-secondary mb-0" style="line-height: 1.8;">
                    Jelajahi pilihan menu kami dan temukan
                    favoritmu untuk menemani aktivitas sehari-hari.
                </p>

                <a href="{{ route('menus.index') }}"
                   class="btn btn-outline-success rounded-pill px-4 mt-4">
                    Lihat Menu
                </a>
            </div>
        </div>
    </div>

</div>

@endsection