
@extends('layouts.app')

@section('title', $artikel->judul . ' - Bento Kopi')

@section('content')

<div class="container py-5">

    {{-- Breadcrumb --}}
    <div class="mb-4">
        <a href="{{ url('/artikel') }}" class="text-decoration-none text-success">
            Artikel
        </a>
        <span class="text-muted"> / {{ $artikel->judul }}</span>
    </div>

    {{-- Detail Artikel --}}
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <h1 class="fw-bold mb-3" style="color:#203D2D;">
                {{ $artikel->judul }}
            </h1>

            <p class="text-muted mb-4">
                {{ $artikel->kategori }}
                <span class="mx-2">•</span>
                {{ $artikel->created_at->format('d M Y') }}
            </p>

            {{-- Gambar --}}
            @if($artikel->gambar &&
                file_exists(public_path('images/' . $artikel->gambar)))

                <img
                    src="{{ asset('images/' . $artikel->gambar) }}"
                    alt="{{ $artikel->judul }}"
                    class="img-fluid w-100 rounded-4 mb-4"
                    style="max-height:450px; object-fit:cover;"
                >

            @endif

            {{-- Isi Artikel --}}
            <div class="article-content"
                 style="line-height:1.9; color:#444; white-space:pre-line;">
                {{ $artikel->isi }}
            </div>

            {{-- Kembali --}}
            <div class="mt-5">
                <a href="{{ url('/artikel') }}"
                   class="btn btn-outline-success rounded-pill px-4">
                    ← Kembali ke Artikel
                </a>
            </div>

        </div>
    </div>

</div>

@endsection
