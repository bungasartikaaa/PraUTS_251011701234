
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
        Temukan lokasi Bento Kopi Pamulang dan hubungi kami
        melalui informasi kontak yang tersedia.
    </p>
</div>

{{-- Kartu kontak --}}
<div class="row justify-content-center g-4 mb-5">

    {{-- Informasi lokasi --}}
    <div class="col-md-6 col-lg-5">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 p-lg-5">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="d-flex align-items-center justify-content-center rounded-circle"
                     style="width: 60px; height: 60px; background-color: #E8F3EA;">
                    <span style="font-size: 28px;">📍</span>
                </div>

                <div>
                    <h4 class="fw-bold mb-1" style="color: #176B45;">
                        Bento Kopi Pamulang
                    </h4>
                    <p class="text-secondary small mb-0">
                        Coffee &amp; Space
                    </p>
                </div>
            </div>

            <hr style="border-color: #DCE7DD;">

            {{-- Alamat --}}
            <div class="mb-4">
                <p class="fw-semibold mb-2">Alamat</p>
                <p class="text-secondary mb-0" style="line-height: 1.8;">
                    Jl. Witana Harja II, Pamulang Barat,
                    Kecamatan Pamulang, Kota Tangerang Selatan,
                    Banten 15417.
                </p>
            </div>

            {{-- WhatsApp --}}
            <div class="mb-4">
                <p class="fw-semibold mb-2">WhatsApp / Telepon</p>
                <p class="text-secondary mb-0">
                    0812-3456-7890
                </p>
                <small class="text-secondary">
                    Nomor demonstrasi untuk keperluan proyek.
                </small>
            </div>

            {{-- Instagram --}}
            <div class="mb-4">
                <p class="fw-semibold mb-2">Instagram</p>
                <p class="text-secondary mb-0">
                    @bentokopi
                </p>
            </div>

            {{-- Tombol Google Maps --}}
            <a href="https://www.google.com/maps/search/?api=1&query=Bento+Kopi+Pamulang"
               target="_blank"
               rel="noopener noreferrer"
               class="btn rounded-pill px-4 py-2 fw-semibold text-white mb-3"
               style="background-color: #176B45;">
                📍 Buka Google Maps
            </a>

            {{-- Tombol Instagram --}}
            <a href="https://www.instagram.com/bentokopi.idn/"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold">
                Kunjungi Instagram
            </a>

        </div>
    </div>

    {{-- Informasi Bento Kopi --}}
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
                    Temukan Kami
                </h5>

                <p class="text-secondary mb-0" style="line-height: 1.8;">
                    Bento Kopi Pamulang hadir sebagai tempat
                    untuk menikmati kopi, bersantai, mengerjakan
                    tugas, dan berkumpul bersama teman.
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
