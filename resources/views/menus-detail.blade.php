@extends('layouts.app')

@section('title', 'Detail Menu - Bento Kopi')

@section('content')

<div class="container py-3">{{-- Tombol kembali --}}
<a href="{{ route('menus.index') }}"
   class="text-decoration-none fw-semibold mb-4 d-inline-block"
   style="color: #176B45;">
    &larr; Kembali ke Menu
</a>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="row g-0">

        {{-- Foto menu --}}
        <div class="col-lg-6">
            <img
                src="{{ asset('images/' . $menu->gambar) }}"
                alt="{{ $menu->nama_menu }}"
                class="w-100 h-100"
                style="min-height: 350px; max-height: 500px; object-fit: cover;"
                onerror="this.onerror=null; this.src='https://placehold.co/600x500?text=Menu+Bento+Kopi';"
            >
        </div>

        {{-- Informasi menu --}}
        <div class="col-lg-6">
            <div class="p-4 p-lg-5">

                <span class="badge rounded-pill px-3 py-2 mb-3"
                      style="background-color: #E8F3EA; color: #176B45;">
                    {{ $menu->kategori }}
                </span>

                <h1 class="fw-bold mb-3"
                    style="color: #26382D;">
                    {{ $menu->nama_menu }}
                </h1>

                <p class="text-secondary mb-4"
                   style="line-height: 1.8;">
                    {{ $menu->deskripsi }}
                </p>

                <p class="text-secondary small mb-1">
                    Harga Menu
                </p>

                <h3 class="fw-bold mb-4"
                    style="color: #176B45;">
                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                </h3>

                <hr>

                {{-- Informasi ketersediaan --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-secondary">Ketersediaan</span>

    @if ($menu->status_tersedia == 1)
        <span class="badge rounded-pill bg-success">
            Tersedia
        </span>
    @else
        <span class="badge rounded-pill bg-danger">
            Tidak Tersedia
        </span>
    @endif
</div>
                {{-- Waktu tersedia --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="text-secondary">Jam operasional</span>

                    <span class="fw-semibold">
                        Setiap hari, 08.00–22.00
                    </span>
                </div>

                <a href="{{ route('menus.index') }}"
                   class="btn rounded-pill px-4 py-2 text-white w-100"
                   style="background-color: #176B45;">
                    Lihat Menu Lainnya
                </a>

            </div>
        </div>

    </div>
</div>

</div>@endsection