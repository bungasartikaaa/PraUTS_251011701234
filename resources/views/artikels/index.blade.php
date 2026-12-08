
@extends('layouts.app')

@section('title', 'Artikel Bento Kopi')

@section('content')

<style>
    /* HALAMAN ARTIKEL */
    .artikel-pagination {
    margin-top: 35px;
}

.artikel-pagination .pagination {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 0;
}

.artikel-pagination .page-link {
    color: #203D2D;
    background: #ffffff;
    border: 1px solid #dee5df;
    border-radius: 8px !important;
    padding: 8px 14px;
    font-size: 14px;
}

.artikel-pagination .page-item.active .page-link {
    background-color: #203D2D;
    border-color: #203D2D;
    color: white;
}

.artikel-pagination .page-link:hover {
    background-color: #E8F2E8;
    color: #176B45;
    border-color: #176B45;
}

.artikel-pagination .page-item.disabled .page-link {
    color: #adb5bd;
    background-color: #f8f9fa;
}
</style>

<div class="artikel-page">

    {{-- TOMBOL KEMBALI --}}
    <div class="container pt-3">
        <a href="{{ url('/') }}"
           class="text-decoration-none fw-semibold mb-4 d-inline-block artikel-back">
            &larr; Kembali
        </a>
    </div>

    <div class="container py-4">

        {{-- HEADER --}}
        <div class="text-center mb-5">

            <span class="text-uppercase fw-semibold artikel-label">
                Bento Kopi Journal
            </span>

            <h1 class="fw-bold mt-2 artikel-title">
                Artikel Bento Kopi
            </h1>

            <p class="text-secondary mb-0">
                Temukan cerita, informasi, dan kabar terbaru dari Bento Kopi.
            </p>

        </div>

        {{-- DAFTAR ARTIKEL --}}
        <div class="row g-4">

            @forelse($artikels as $artikel)

                <div class="col-md-6 col-lg-4">

                    <div class="card artikel-card h-100 shadow-sm overflow-hidden">

                        {{-- GAMBAR ARTIKEL --}}
                        @if($artikel->gambar)

                            <img
                                src="{{ asset('storage/' . $artikel->gambar) }}"
                                alt="{{ $artikel->judul }}"
                                class="artikel-image"
                                loading="lazy">

                        @else

                            <div class="artikel-image d-flex justify-content-center align-items-center">
                                <span style="font-size:45px; color:#176B45;">
                                    ☕
                                </span>
                            </div>

                        @endif

                        {{-- KONTEN ARTIKEL --}}
                        <div class="card-body p-4 d-flex flex-column">

                            {{-- KATEGORI --}}
                            @if($artikel->kategori)
                                <span class="badge rounded-pill align-self-start px-3 py-2 mb-3 artikel-category">
                                    {{ $artikel->kategori }}
                                </span>
                            @endif

                            {{-- JUDUL --}}
                            <h5 class="fw-bold artikel-heading">
                                {{ $artikel->judul }}
                            </h5>

                            {{-- DESKRIPSI --}}
                            <p class="artikel-description">
                                {{ \Illuminate\Support\Str::limit(
                                    strip_tags($artikel->isi), 120
                                ) }}
                            </p>

                            {{-- LINK DETAIL --}}
                            <div class="mt-auto pt-2">

                                <a href="{{ route('artikels.show', $artikel->slug) }}"
                                   class="text-decoration-none fw-semibold artikel-link">
                                    Baca Selengkapnya →
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="artikel-empty text-center py-5">

                        <div class="mb-3" style="font-size:45px;">
                            ☕
                        </div>

                        <h5 class="fw-bold artikel-title">
                            Belum Ada Artikel
                        </h5>

                        <p class="text-secondary mb-0">
                            Artikel akan segera hadir.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($artikels->hasPages())

            <div class="artikel-pagination d-flex justify-content-center mt-5">
                {{ $artikels->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
