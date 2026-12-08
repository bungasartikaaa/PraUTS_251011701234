
@extends('layouts.admin')

@section('title', 'Detail Artikel Bento Kopi')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold" style="color:#203D2D;">
                Detail Artikel
            </h2>

            <p class="text-secondary mb-0">
                Informasi lengkap artikel Bento Kopi.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.artikels.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('admin.artikels.edit', $artikel->id) }}"
               class="btn btn-warning">
                Edit Artikel
            </a>
        </div>
    </div>

    {{-- Detail Artikel --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            {{-- Judul --}}
            <h3 class="fw-bold mb-3" style="color:#203D2D;">
                {{ $artikel->judul }}
            </h3>

            {{-- Informasi Artikel --}}
            <div class="d-flex flex-wrap gap-3 mb-4 text-secondary">

                <span>
                    <strong>Kategori:</strong>
                    {{ $artikel->kategori ?? '-' }}
                </span>

                <span>
                    <strong>Status:</strong>

                    @if($artikel->status)
                        <span class="badge bg-success">Terbit</span>
                    @else
                        <span class="badge bg-danger">Draft</span>
                    @endif
                </span>

                <span>
                    <strong>Tanggal:</strong>
                    {{ $artikel->created_at->format('d-m-Y H:i') }}
                </span>

            </div>

            <hr>

            {{-- Gambar Artikel --}}
            @if($artikel->gambar && file_exists(public_path('images/'.$artikel->gambar)))

                <div class="text-center mb-4">
                    <img
                        src="{{ asset('images/'.$artikel->gambar) }}"
                        alt="{{ $artikel->judul }}"
                        class="img-fluid rounded-4"
                        style="max-height:400px; object-fit:contain;"
                    >
                </div>

            @else

                <div class="bg-light rounded-4 p-5 text-center mb-4">
                    <p class="text-secondary mb-0">
                        Tidak ada gambar artikel.
                    </p>
                </div>

            @endif

            {{-- Isi Artikel --}}
            <div class="mb-4">

                <h5 class="fw-bold mb-3" style="color:#203D2D;">
                    Isi Artikel
                </h5>

                <div style="line-height:1.8; text-align:justify; white-space:normal;">
                    {!! nl2br(e($artikel->isi)) !!}
                </div>

            </div>

            <hr>

            {{-- Informasi Tambahan --}}
            <div class="text-secondary small">
                <p class="mb-1">
                    <strong>Slug:</strong>
                    {{ $artikel->slug }}
                </p>

                <p class="mb-0">
                    <strong>Terakhir diperbarui:</strong>
                    {{ $artikel->updated_at->format('d-m-Y H:i') }}
                </p>
            </div>

        </div>
    </div>

</div>

@endsection
