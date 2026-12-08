
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold mb-1" style="color: #203D2D;">
                Kelola Artikel
            </h3>
            <p class="text-muted mb-0">
                Daftar artikel dan berita Bento Kopi.
            </p>
        </div>

        <a href="{{ route('admin.artikels.create') }}" class="btn btn-success">
            + Tambah Artikel
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        /* TABEL ARTIKEL */
        .artikel-table {
            border-color: #dee5df;
            margin-bottom: 0;
        }

        .artikel-table th {
            background-color: #203D2D !important;
            color: white !important;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
            padding: 13px 10px;
            border-color: #dee5df;
        }

        .artikel-table td {
            vertical-align: middle;
            border-color: #dee5df;
            padding: 12px 10px;
        }

        .artikel-table tbody tr:hover {
            background-color: #f1f7f2;
        }

        .artikel-table img {
            border: 1px solid #dee5df;
            padding: 2px;
            background-color: white;
        }

        /* SEARCH */
        .artikel-search .form-control {
            border: 1px solid #dce5dd;
            border-radius: 8px;
            padding: 9px 12px;
        }

        .artikel-search .form-control:focus {
            border-color: #203D2D;
            box-shadow: 0 0 0 0.15rem rgba(32, 61, 45, 0.12);
        }

        /* PAGINATION ARTIKEL */
        .artikel-pagination nav div:first-child {
            display: none;
        }

        .artikel-pagination nav div:last-child {
            display: flex;
            justify-content: flex-end;
        }

        .artikel-pagination .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .artikel-pagination .page-link {
            color: #203D2D;
            border: 1px solid #dce5dd;
            border-radius: 8px !important;
            padding: 7px 12px;
            font-size: 13px;
            background-color: white;
        }

        .artikel-pagination .page-item.active .page-link {
            background-color: #203D2D;
            border-color: #203D2D;
            color: white;
        }

        .artikel-pagination .page-item.disabled .page-link {
            color: #adb5bd;
            background-color: #f8f9fa;
        }

        .artikel-pagination .page-link:hover {
            background-color: #eaf2ec;
            color: #203D2D;
            border-color: #203D2D;
        }

        /* RESPONSIVE */
        @media (max-width: 576px) {
            .artikel-pagination nav div:last-child {
                justify-content: center;
            }

            .artikel-pagination .page-link {
                padding: 6px 10px;
            }
        }
    </style>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- SEARCH ARTIKEL --}}
            <form action="{{ route('admin.artikels.index') }}"
                  method="GET"
                  class="d-flex gap-2">


    
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari judul atau kategori artikel..."
                            value="{{ request('search') }}"
                        >

                    <div class="col-auto">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-search"></i> Cari
                        </button>

                    </div>

                </div>
            </form>

            {{-- TABEL ARTIKEL --}}
            <div class="table-responsive">

                <table class="table table-bordered table-hover artikel-table">

                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Gambar</th>
                            <th>Judul Artikel</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($artikels as $artikel)

                            <tr>

                                <td class="text-center">
                                    {{ $artikels->firstItem() + $loop->index }}
                                </td>

                                <td class="text-center">

                                    @if ($artikel->gambar && file_exists(public_path('images/' . $artikel->gambar)))

                                        <img
                                            src="{{ asset('images/' . $artikel->gambar) }}"
                                            alt="{{ $artikel->judul }}"
                                            width="90"
                                            height="65"
                                            style="object-fit: cover; border-radius: 6px;"
                                        >

                                    @else

                                        <span class="text-muted small">
                                            Tidak ada gambar
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $artikel->judul }}
                                </td>

                                <td class="text-center">
                                    {{ $artikel->kategori ?? '-' }}
                                </td>

                                <td class="text-center">

                                    @if ($artikel->status)
                                        <span class="badge bg-success">Terbit</span>
                                    @else
                                        <span class="badge bg-secondary">Draft</span>
                                    @endif

                                </td>

                                <td>

                                    <div class="d-flex flex-wrap gap-1 justify-content-center">

                                        <a
                                            href="{{ route('admin.artikels.show', $artikel->id) }}"
                                            class="btn btn-sm btn-info text-white"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('admin.artikels.edit', $artikel->id) }}"
                                            class="btn btn-sm btn-warning"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.artikels.destroy', $artikel->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus artikel ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    @if (request('search'))
                                        Artikel yang dicari tidak ditemukan.
                                    @else
                                        Belum ada artikel.
                                    @endif
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

                {{-- INFORMASI JUMLAH ARTIKEL --}}
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <small class="text-muted">
                    Menampilkan
                    {{ $artikels->firstItem() ?? 0 }}–{{ $artikels->lastItem() ?? 0 }}
                    dari {{ $artikels->total() }} artikel
                </small>
            </div>

            </div>

            {{-- PAGINATION --}}
            @if ($artikels->hasPages())

                <div class="artikel-pagination mt-3">
                    {{ $artikels->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>

            @endif

        </div>
    </div>

</div>

@endsection
