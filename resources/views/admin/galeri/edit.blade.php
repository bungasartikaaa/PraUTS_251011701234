
@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold" style="color:#203D2D;">
            Edit Foto Galeri
        </h2>
        <p class="text-secondary mb-0">
            Perbarui informasi dan dokumentasi Bento Kopi.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">

        <form action="{{ route('admin.galeris.update', $galeri->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="judul" class="form-label fw-semibold">
                    Judul Foto
                </label>

                <input type="text"
                       name="judul"
                       id="judul"
                       class="form-control @error('judul') is-invalid @enderror"
                       value="{{ old('judul', $galeri->judul) }}"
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
                          placeholder="Masukkan deskripsi foto">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>

                @error('deskripsi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Foto Saat Ini
                </label>

                <div class="mb-3">
                    <img src="{{ asset('images/galeri/'.$galeri->gambar) }}"
                         alt="{{ $galeri->judul }}"
                         class="rounded-3"
                         style="width:220px; height:150px; object-fit:cover;">
                </div>

                <label for="gambar" class="form-label fw-semibold">
                    Ganti Foto
                </label>

                <input type="file"
                       name="gambar"
                       id="gambar"
                       class="form-control @error('gambar') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-secondary">
                    Kosongkan jika tidak ingin mengganti foto.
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

                    <option value="1"
                        {{ old('status', (string) $galeri->status) === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ old('status', (string) $galeri->status) === '0' ? 'selected' : '' }}>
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
                    Simpan Perubahan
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
