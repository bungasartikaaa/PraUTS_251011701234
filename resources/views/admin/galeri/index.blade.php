
@extends('layouts.admin')

@section('title', 'Kelola Galeri')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold" style="color:#203D2D;">
                Kelola Galeri
            </h2>
            <p class="text-secondary mb-0">
                Kelola dokumentasi dan foto Bento Kopi.
            </p>
        </div>

        <a href="{{ route('admin.galeris.create') }}"
           class="btn btn-success">
            + Tambah Foto
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Daftar Galeri --}}
    <div class="card border-0 shadow-sm rounded-4 p-4">

        <div class="row g-4">

            @forelse($galeris as $galeri)

                <div class="col-md-4 col-lg-3">
                    <div class="card border rounded-4 h-100 overflow-hidden">

                        <img
                            src="{{ asset('images/galeri/'.$galeri->gambar) }}"
                            alt="{{ $galeri->judul }}"
                            class="w-100"
                            style="height:190px; object-fit:cover;"
                        >

                        <div class="card-body">

                            <h6 class="fw-bold">
                                {{ $galeri->judul }}
                            </h6>

                            <p class="text-secondary small">
                                {{ $galeri->deskripsi ?? 'Tidak ada deskripsi.' }}
                            </p>

                            <div class="mb-3">
                                @if($galeri->status)
                                    <span class="badge bg-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>

                            <div class="d-flex gap-2">

                                <a href="{{ route('admin.galeris.edit', $galeri->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.galeris.destroy', $galeri->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <p class="text-secondary mb-0">
                        Belum ada foto galeri.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $galeris->links() }}
        </div>

    </div>

</div>

@endsection
