
@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold" style="color:#203D2D;">
            Tambah Foto Galeri
        </h2>
        <p class="text-secondary mb-0">
            Tambahkan dokumentasi dan foto kegiatan Bento Kopi.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">

        <form action="{{ route('admin.galeris.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label for="judul" class="form-label fw-semibold">
                    Judul Foto
                </label>

                <input type="text"
                       name="judul"
                       id="judul"
                       class="form-control @error('judul') is-invalid @enderror"
                       value="{{ old('judul') }}"
                       placeholder="Masukkan judul foto"
                       required>

                @error('judul')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label fw-semibold">
                    Deskripsi
                </label>

                <textarea name="deskripsi"
                          id="deskripsi"
                          rows="4"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          placeholder="Masukkan deskripsi foto">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label fw-semibold">
                    Pilih Foto
                </label>

                <input type="file"
                       name="gambar"
                       id="gambar"
                       class="form-control @error('gambar') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp"
                       required>

                <small class="text-secondary">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>

                @error('gambar')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="form-label fw-semibold">
                    Status
                </label>

                <select name="status"
                        id="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required>

                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>

                @error('status')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-success">
                    Simpan Foto
                </button>

                <a href="{{ route('admin.galeris.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
