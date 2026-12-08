
@extends('layouts.admin')

@section('title', 'Tambah Artikel Bento Kopi')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-bold" style="color:#203D2D;">
            Tambah Artikel
        </h2>

        <p class="text-secondary mb-0">
            Tambahkan artikel atau berita terbaru Bento Kopi.
        </p>
    </div>

    {{-- Notifikasi Error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0" style="color:#203D2D;">
                Form Artikel
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.artikels.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- Judul --}}
                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">
                        Judul Artikel <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="judul"
                        id="judul"
                        class="form-control @error('judul') is-invalid @enderror"
                        placeholder="Masukkan judul artikel"
                        value="{{ old('judul') }}"
                        required
                    >

                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="mb-3">
                    <label for="kategori" class="form-label fw-semibold">
                        Kategori
                    </label>

                    <input
                        type="text"
                        name="kategori"
                        id="kategori"
                        class="form-control @error('kategori') is-invalid @enderror"
                        placeholder="Contoh: Berita, Promo, Kegiatan"
                        value="{{ old('kategori') }}"
                    >

                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div class="mb-3">
                    <label for="gambar" class="form-label fw-semibold">
                        Gambar Artikel
                    </label>

                    <input
                        type="file"
                        name="gambar"
                        id="gambar"
                        class="form-control @error('gambar') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="text-secondary">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                    {{-- Preview Gambar --}}
                    <div class="mt-3">
                        <img
                            id="previewGambar"
                            src=""
                            alt="Preview Gambar"
                            style="display:none; max-width:250px; max-height:180px; object-fit:cover; border-radius:10px;"
                        >
                    </div>
                </div>

                {{-- Isi Artikel --}}
                <div class="mb-3">
                    <label for="isi" class="form-label fw-semibold">
                        Isi Artikel <span class="text-danger">*</span>
                    </label>

                    <textarea
                        name="isi"
                        id="isi"
                        rows="8"
                        class="form-control @error('isi') is-invalid @enderror"
                        placeholder="Tuliskan isi artikel di sini..."
                        required
                    >{{ old('isi') }}</textarea>

                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">
                        Status Artikel <span class="text-danger">*</span>
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required
                    >
                        <option value="1"
                            {{ old('status', '1') == '1' ? 'selected' : '' }}>
                            Terbit
                        </option>

                        <option value="0"
                            {{ old('status') == '0' ? 'selected' : '' }}>
                            Draft
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.artikels.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        Simpan Artikel
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- Preview Gambar Tanpa CDN --}}
<script>
    document.getElementById('gambar').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewGambar');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    });
</script>

@endsection
