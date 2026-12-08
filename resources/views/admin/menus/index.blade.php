
@extends('layouts.admin')

@section('title', 'Kelola Menu Bento Kopi')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold" style="color:#203D2D;">
                Kelola Menu
            </h2>
            <p class="text-secondary mb-0">
                Data makanan dan minuman Bento Kopi
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.menus.pdf') }}"
               target="_blank"
               class="btn btn-danger">
                Export Semua PDF
            </a>

            <a href="{{ route('admin.menus.create') }}"
               class="btn btn-success">
                + Tambah Menu
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <style>
        .menu-table th {
            background-color: #203D2D;
            color: white;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        .menu-table td {
            vertical-align: middle;
            border-color: #dee5df;
        }

        .menu-table tbody tr:hover {
            background-color: #f1f7f2;
        }

        .menu-table img {
            border: 1px solid #dee5df;
            padding: 2px;
        }

        .menu-pagination nav div:first-child {
            display: none;
        }

        .menu-pagination nav div:last-child {
            display: flex;
            justify-content: flex-end;
        }

        .menu-pagination .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .menu-pagination .page-link {
            color: #203D2D;
            border: 1px solid #dce5dd;
            border-radius: 8px !important;
            padding: 7px 12px;
            font-size: 13px;
            background-color: white;
        }

        .menu-pagination .page-item.active .page-link {
            background-color: #203D2D;
            border-color: #203D2D;
            color: white;
        }

        .menu-pagination .page-item.disabled .page-link {
            color: #adb5bd;
            background-color: #f8f9fa;
        }

        .menu-pagination .page-link:hover {
            background-color: #eaf2ec;
            color: #203D2D;
            border-color: #203D2D;
        }
    </style>

    {{-- Card Tabel Menu --}}
    <div class="card border-0 shadow-sm">

        {{-- Search Menu --}}
        <div class="p-3 border-bottom">
            <form action="{{ route('admin.menus.index') }}"
                  method="GET"
                  class="d-flex gap-2">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama menu atau kategori..."
                    value="{{ request('search') }}"
                >

                <button type="submit" class="btn btn-success">
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.menus.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Tabel Menu --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 menu-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($menus as $menu)
                        <tr>
                            <td class="text-center">
                                {{ $menus->firstItem() + $loop->index }}
                            </td>

                            <td class="text-center">
                                @if($menu->gambar)
                                    <img
                                        src="{{ asset('images/'.$menu->gambar) }}"
                                        width="65"
                                        height="55"
                                        style="object-fit:cover"
                                        class="rounded"
                                        alt="{{ $menu->nama_menu }}"
                                    >
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $menu->nama_menu }}</td>

                            <td class="text-center">
                                {{ $menu->kategori }}
                            </td>

                            <td>
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </td>

                            <td class="text-center">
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

                            <td>
                                <div class="d-flex justify-content-center gap-1 flex-wrap">

                                    <a href="{{ route('admin.menus.edit', $menu->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.menus.destroy', $menu->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.menus.pdf.single', $menu->id) }}"
                                       target="_blank"
                                       class="btn btn-danger btn-sm">
                                        PDF
                                    </a>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-3 border-top">

            <small class="text-secondary">
                Menampilkan
                <strong>{{ $menus->firstItem() ?? 0 }}</strong>
                -
                <strong>{{ $menus->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $menus->total() }}</strong> menu
            </small>

            <div class="menu-pagination">
                {{ $menus->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

@endsection
