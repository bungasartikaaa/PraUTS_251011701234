
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid py-3">

    {{-- Header Dashboard --}}
    <div class="mb-4">
        <h2 class="fw-bold" style="color:#203D2D;">Dashboard</h2>
        <p class="text-secondary">
            Selamat datang di Admin Panel Bento Kopi.
        </p>
    </div>

    {{-- Ringkasan Dashboard --}}
    <div class="row g-3 mb-4">

        {{-- Total Menu --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <h6 class="text-secondary">Total Menu</h6>
                <h2 class="fw-bold" style="color:#203D2D;">
                    {{ $totalMenu }}
                </h2>
                <a href="{{ route('admin.menus.index') }}"
                   class="text-decoration-none">
                    Kelola Menu →
                </a>
            </div>
        </div>

        {{-- Total Artikel --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <h6 class="text-secondary">Total Artikel</h6>
                <h2 class="fw-bold" style="color:#203D2D;">
                    {{ $totalArtikel }}
                </h2>
                <a href="{{ route('admin.artikels.index') }}"
                   class="text-decoration-none">
                    Kelola Artikel →
                </a>
            </div>
        </div>

        {{-- Total Galeri --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <h6 class="text-secondary">Foto Galeri</h6>
                <h2 class="fw-bold" style="color:#203D2D;">
                    {{ $totalGaleri }}
                </h2>
                <span class="text-secondary">
                    Dokumentasi usaha
                </span>
            </div>
        </div>

        {{-- Menu Tidak Tersedia --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <h6 class="text-secondary">Menu Tidak Tersedia</h6>
                <h2 class="fw-bold text-danger">
                    {{ $menuTidakTersedia }}
                </h2>
                <span class="text-secondary">
                    Menu nonaktif
                </span>
            </div>
        </div>

    </div>

    {{-- Administrator --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

        <h5 class="fw-bold" style="color:#203D2D;">
            Administrator
        </h5>

        <p class="mb-1">
            {{ auth()->user()->name ?? 'Administrator' }}
        </p>

        <p class="text-secondary mb-0">
            {{ auth()->user()->email ?? '-' }}
        </p>

    </div>

    {{-- Menu Terbaru --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0" style="color:#203D2D;">
                Menu Terbaru
            </h5>

            <a href="{{ route('admin.menus.index') }}"
               class="text-decoration-none">
                Lihat Semua →
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle table-hover">

                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($menuTerbaru as $menu)
                        <tr>
                            <td>{{ $menu->nama_menu }}</td>

                            <td>{{ $menu->kategori }}</td>

                            <td>
                                Rp{{ number_format($menu->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($menu->status_tersedia)
                                    <span class="badge bg-success">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"
                                class="text-center text-secondary py-3">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- Artikel Terbaru --}}
    <div class="card border-0 shadow-sm rounded-4 p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="fw-bold mb-0" style="color:#203D2D;">
                Artikel Terbaru
            </h5>

            <a href="{{ route('admin.artikels.index') }}"
               class="text-decoration-none">
                Lihat Semua →
            </a>

        </div>

        <div class="table-responsive">
            <table class="table align-middle table-hover">

                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Judul Artikel</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($artikelTerbaru as $artikel)
                        <tr>

                            <td>
                                @if($artikel->gambar)
                                    <img
                                        src="{{ asset('images/'.$artikel->gambar) }}"
                                        alt="{{ $artikel->judul }}"
                                        width="65"
                                        height="50"
                                        style="object-fit:cover; border-radius:7px;"
                                    >
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $artikel->judul }}
                            </td>

                            <td>
                                {{ $artikel->kategori ?? '-' }}
                            </td>

                            <td>
                                @if($artikel->status)
                                    <span class="badge bg-success">
                                        Terbit
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $artikel->created_at->format('d-m-Y') }}
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="5"
                                class="text-center text-secondary py-4">
                                Belum ada artikel yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection
