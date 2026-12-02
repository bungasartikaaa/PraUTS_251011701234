@extends('layouts.app')

@section('title', 'Menu Bento Kopi')

@section('content')

<div class="container-fluid py-4 py-lg-5">

    {{-- HEADER HALAMAN --}}
    <div class="text-center mb-5">

        <span class="badge rounded-pill px-3 py-2 mb-3"
              style="background-color: #E8F2E8; color: #176B45; letter-spacing: 2px;">
            BENTO KOPI
        </span>

        <h1 class="fw-bold mb-3"
            style="color: #203D2D; font-size: clamp(2rem, 5vw, 3rem);">
            Temukan Menu Favoritmu
        </h1>

        <p class="text-secondary mx-auto"
           style="max-width: 600px; line-height: 1.8;">
            Dari kopi favorit sampai makanan lezat, temukan teman terbaik
            untuk menemani harimu di Bento Kopi.
        </p>

        <div class="mx-auto mt-4"
             style="width: 65px; height: 4px; border-radius: 10px; background-color: #176B45;">
        </div>

    </div>

    {{-- DAFTAR MENU BERDASARKAN KATEGORI --}}
    @forelse ($menus as $kategori => $daftarMenu)

        @php
            $daftarMenu = $daftarMenu->values();
            $perHalaman = 6;
            $totalMenu = $daftarMenu->count();
            $totalHalaman = (int) ceil($totalMenu / $perHalaman);

            $namaParameter = 'halaman_' . \Illuminate\Support\Str::slug($kategori);
            $halaman = max(1, (int) request()->query($namaParameter, 1));
            $halaman = min($halaman, max(1, $totalHalaman));

            $menuHalaman = $daftarMenu
                ->slice(($halaman - 1) * $perHalaman, $perHalaman);
        @endphp

        <section class="mb-5"
                 id="{{ \Illuminate\Support\Str::slug($kategori) }}">

            {{-- JUDUL KATEGORI --}}
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4 pb-3"
                 style="border-bottom: 1px solid #DCE7DD;">

                <div>
                    <p class="small fw-semibold text-uppercase mb-1"
                       style="color: #176B45; letter-spacing: 2px;">
                        Pilihan Menu
                    </p>

                    <h2 class="fw-bold mb-1" style="color: #203D2D;">
                        {{ $kategori }}
                    </h2>

                    <p class="text-secondary small mb-0">
                        Menampilkan {{ $menuHalaman->count() }}
                        dari {{ $totalMenu }} menu
                    </p>
                </div>

                <span class="rounded-pill px-3 py-2 small"
                      style="background-color: #E8F2E8; color: #176B45;">
                    {{ $totalMenu }} pilihan
                </span>

            </div>

            {{-- GRID KARTU MENU --}}
            <div class="row g-4">

                @foreach ($menuHalaman as $menu)

                    <div class="col-12 col-sm-6 col-lg-4">

                        <article class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm"
                                 style="transition: transform .25s ease, box-shadow .25s ease;"
                                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 25px rgba(23,107,69,.12)'"
                                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow=''">

                            {{-- FOTO PRODUK --}}
                            <div class="position-relative overflow-hidden"
                                 style="background-color: #E8F2E8;">

                                <img
                                    src="{{ asset('images/' . $menu->gambar) }}"
                                    alt="{{ $menu->nama_menu }}"
                                    loading="lazy"
                                    class="w-100"
                                    style="height: 230px; object-fit: cover;"
                                    onerror="this.onerror=null; this.src='https://placehold.co/600x400?text=Bento+Kopi';"
                                >

                                <span class="position-absolute top-0 start-0 m-3 badge rounded-pill px-3 py-2 shadow-sm"
                                      style="background-color: rgba(255,255,255,.95); color: #176B45;">
                                    {{ $menu->kategori }}
                                </span>

                            </div>

                            {{-- INFORMASI PRODUK --}}
                            <div class="card-body d-flex flex-column p-4">

                                <h3 class="h5 fw-bold mb-2"
                                    style="color: #203D2D;">
                                    {{ $menu->nama_menu }}
                                </h3>

                                <p class="text-secondary small mb-4"
                                   style="line-height: 1.8;">
                                    {{ \Illuminate\Support\Str::limit($menu->deskripsi, 100) }}
                                </p>

                                <div class="d-flex align-items-end justify-content-between gap-2 mt-auto pt-3"
                                     style="border-top: 1px solid #EDF1ED;">

                                    <div>
                                        <small class="text-secondary d-block mb-1">
                                            Harga
                                        </small>

                                        <span class="fw-bold"
                                              style="font-size: 1.15rem; color: #176B45;">
                                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <a href="{{ route('menus.show', $menu->id) }}"
                                       class="btn btn-success rounded-pill px-3 py-2 fw-semibold"
                                       style="background-color: #176B45; border-color: #176B45; font-size: 13px;">
                                        Lihat Detail
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>

                @endforeach

            </div>

            {{-- PAGINATION SETIAP KATEGORI --}}
            @if ($totalHalaman > 1)

                <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 mt-4">

                    {{-- PREVIOUS --}}
                    @if ($halaman > 1)
                        <a href="{{ request()->fullUrlWithQuery([
                            $namaParameter => $halaman - 1
                        ]) }}#{{ \Illuminate\Support\Str::slug($kategori) }}"
                           class="btn btn-outline-success rounded-pill px-3">
                            &larr; Previous
                        </a>
                    @endif

                    {{-- NOMOR HALAMAN --}}
                    @for ($i = 1; $i <= $totalHalaman; $i++)

                        <a href="{{ request()->fullUrlWithQuery([
                            $namaParameter => $i
                        ]) }}#{{ \Illuminate\Support\Str::slug($kategori) }}"
                           aria-current="{{ $halaman === $i ? 'page' : 'false' }}"
                           class="btn rounded-circle d-flex align-items-center justify-content-center"
                           style="width: 40px; height: 40px;
                           {{ $halaman === $i
                                ? 'background-color: #176B45; color: white; border-color: #176B45;'
                                : 'background-color: white; color: #176B45; border: 1px solid #DCE7DD;' }}">
                            {{ $i }}
                        </a>

                    @endfor

                    {{-- NEXT --}}
                    @if ($halaman < $totalHalaman)
                        <a href="{{ request()->fullUrlWithQuery([
                            $namaParameter => $halaman + 1
                        ]) }}#{{ \Illuminate\Support\Str::slug($kategori) }}"
                           class="btn btn-outline-success rounded-pill px-3">
                            Next &rarr;
                        </a>
                    @endif

                </div>

                <p class="text-center text-secondary small mt-3">
                    Halaman {{ $halaman }} dari {{ $totalHalaman }}
                </p>

            @endif

        </section>

    @empty

        {{-- JIKA MENU KOSONG --}}
        <div class="bg-white rounded-4 shadow-sm text-center p-5">
            <h2 class="h4 fw-bold" style="color: #203D2D;">
                Menu Belum Tersedia
            </h2>

            <p class="text-secondary mb-0">
                Saat ini belum ada menu yang tersedia.
            </p>
        </div>

    @endforelse

    {{-- PENUTUP HALAMAN --}}
    <div class="rounded-4 text-center p-4 p-lg-5 mt-5"
         style="background-color: #E8F2E8;">

        <h3 class="fw-bold mb-2" style="color: #203D2D;">
            Sudah Menemukan Favoritmu?
        </h3>

        <p class="text-secondary mb-0">
            Pilih menu yang cocok untuk menemani waktu santaimu di Bento Kopi.
        </p>

    </div>

</div>

@endsection