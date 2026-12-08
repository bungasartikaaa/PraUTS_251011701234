
@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')

<style>
    .profil-table {
        border-color: #dee5df;
        margin-bottom: 0;
    }

    .profil-table th {
        background-color: #203D2D !important;
        color: white !important;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
        border-color: #dee5df;
        padding: 13px 12px;
    }

    .profil-table td {
        vertical-align: middle;
        text-align: center;
        border-color: #dee5df;
        padding: 12px;
    }

    .profil-table tbody tr:hover > * {
        background-color: #f1f7f2;
    }

    .profil-table img {
        width: 75px;
        height: 75px;
        object-fit: cover;
        border: 1px solid #dee5df;
        padding: 2px;
        border-radius: 8px;
    }

    .profil-table .btn {
        white-space: nowrap;
    }

    .profil-table .alamat-cell {
        min-width: 180px;
        max-width: 250px;
        text-align: left;
    }

    .profil-table .aksi-cell {
        min-width: 140px;
    }

    .profil-pagination nav div:first-child {
    display: none;
}

.profil-pagination nav div:last-child {
    display: flex;
    justify-content: flex-end;
}

.profil-pagination .pagination {
    margin-bottom: 0;
    gap: 5px;
}

.profil-pagination .page-link {
    color: #203D2D;
    border: 1px solid #dce5dd;
    border-radius: 8px !important;
    padding: 7px 12px;
    font-size: 13px;
    background-color: white;
}

.profil-pagination .page-item.active .page-link {
    background-color: #203D2D;
    border-color: #203D2D;
    color: white;
}

.profil-pagination .page-item.disabled .page-link {
    color: #adb5bd;
    background-color: #f8f9fa;
}

.profil-pagination .page-link:hover {
    background-color: #eaf2ec;
    color: #203D2D;
    border-color: #203D2D;
}
</style>

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold" style="color:#203d2d;">
                Profil Perusahaan
            </h2>
            <p class="text-secondary mb-0">
                Kelola informasi profil perusahaan Bento Kopi.
            </p>
        </div>

        <a href="{{ route('admin.profil-perusahaan.create') }}"
           class="btn text-white"
           style="background:#203d2d;">
            + Tambah Profil
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        
    </div>

    <form action="{{ route('admin.profil-perusahaan.index') }}"
          method="GET"
          class="d-flex gap-2">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama, alamat, email, atau telepon..."
            value="{{ request('search') }}">

        <button type="submit"
                class="btn text-white"
                style="background-color: #203D2D; border-radius: 8px;">
                Cari
        </button>

    </form>

</div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle profil-table">

                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th style="width:110px;">Foto</th>
                            <th>Nama Perusahaan</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Jam Operasional</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($profils as $profil)

                            <tr>
                                <td>
                                    {{ $profils->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if($profil->foto)
                                        <img
                                            src="{{ asset('storage/' . $profil->foto) }}"
                                            alt="Foto {{ $profil->nama_perusahaan }}"
                                            loading="lazy">
                                    @else
                                        <span class="text-muted small">
                                            Belum ada foto
                                        </span>
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    {{ $profil->nama_perusahaan }}
                                </td>

                                <td class="alamat-cell">
                                    {{ $profil->alamat ?? '-' }}
                                </td>

                                <td>
                                    {{ $profil->telepon ?? '-' }}
                                </td>

                                <td>
                                    {{ $profil->jam_operasional ?? '-' }}
                                </td>

                                <td class="aksi-cell">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('admin.profil-perusahaan.edit', $profil->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.profil-perusahaan.destroy', $profil->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus profil ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">
                                    Belum ada data profil perusahaan.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            
{{-- PAGINATION --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-3 border-top">

    <small class="text-secondary">
        Menampilkan
        <strong>{{ $profils->firstItem() ?? 0 }}</strong>
        -
        <strong>{{ $profils->lastItem() ?? 0 }}</strong>
        dari
        <strong>{{ $profils->total() }}</strong> profil perusahaan
    </small>

    <div class="profil-pagination">
        {{ $profils->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>

</div>


        </div>
    </div>

</div>

@endsection
