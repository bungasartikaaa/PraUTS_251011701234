@extends('layouts.app')

@section('title', 'Profile')

@section('content')

{{-- Header Profile --}}
<div class="text-center mb-5">
    <p class="fw-semibold mb-2" style="color: #176B45; letter-spacing: 2px;">
        ABOUT US
    </p>

    <h1 class="fw-bold mb-3" style="color: #26382D;">
        Mengenal Bento Kopi
    </h1>

    <p class="text-secondary mx-auto" style="max-width: 650px;">
        Tempat untuk menikmati kopi, makanan, dan waktu berkualitas
        bersama orang-orang terdekat.
    </p>
</div>

{{-- Cerita Bento Kopi --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
    <div class="row g-0 align-items-center">

        <div class="col-lg-5">
            <img src="{{ asset('images/profile.jpg') }}"
                 alt="Suasana Bento Kopi"
                 class="w-100"
                 style="height: 320px; object-fit: cover;"
                 onerror="this.style.display='none';">
        </div>

        <div class="col-lg-7">
            <div class="p-4 p-lg-5">
                <h3 class="fw-bold mb-3" style="color: #176B45;">
                    Tentang Kami
                </h3>

                <p class="text-secondary" style="line-height: 1.9;">
                    Bento Kopi merupakan usaha di bidang food and beverage
                    yang menyediakan berbagai pilihan minuman kopi,
                    non-coffee, makanan berat, dan snack.
                </p>

                <p class="text-secondary mb-0" style="line-height: 1.9;">
                    Bento Kopi menjadi tempat untuk menikmati makanan
                    dan minuman sekaligus bersantai dan berkumpul bersama
                    teman.
                </p>
            </div>
        </div>

    </div>
</div>

{{-- Keunggulan --}}
<div class="text-center mb-4">
    <h2 class="fw-bold" style="color: #26382D;">
        Kenapa Bento Kopi?
    </h2>
    <p class="text-secondary">
        Lebih dari sekadar tempat menikmati kopi.
    </p>
</div>

<div class="row g-4 mb-5">

    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                 style="width: 65px; height: 65px; background-color: #E8F3EA;">
                <span style="font-size: 28px;">☕</span>
            </div>
            <h5 class="fw-bold">Pilihan Menu</h5>
            <p class="text-secondary small mb-0">
                Beragam pilihan kopi, minuman non-coffee, makanan berat,
                dan snack.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                 style="width: 65px; height: 65px; background-color: #E8F3EA;">
                <span style="font-size: 28px;">🌿</span>
            </div>
            <h5 class="fw-bold">Tempat Bersantai</h5>
            <p class="text-secondary small mb-0">
                Tempat untuk beristirahat sejenak dari kesibukan sehari-hari.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                 style="width: 65px; height: 65px; background-color: #E8F3EA;">
                <span style="font-size: 28px;">👥</span>
            </div>
            <h5 class="fw-bold">Tempat Berkumpul</h5>
            <p class="text-secondary small mb-0">
                Cocok untuk menghabiskan waktu dan berbincang bersama teman.
            </p>
        </div>
    </div>

</div>

{{-- Tombol ke Menu --}}
<div class="text-center rounded-4 p-4 p-md-5"
     style="background-color: #176B45; color: white;">

    <h3 class="fw-bold mb-3">
        Temukan Menu Favoritmu
    </h3>

    <p class="mb-4">
        Lihat berbagai pilihan menu yang tersedia di Bento Kopi.
    </p>

    <a href="{{ route('menus.index') }}"
       class="btn btn-light rounded-pill px-4 py-2 fw-semibold"
       style="color: #176B45;">
        Lihat Menu
    </a>

</div>

@endsection