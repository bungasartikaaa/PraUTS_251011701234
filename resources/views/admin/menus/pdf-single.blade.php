<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Menu Bento Kopi</title>

    <style>
        body {
            font-family: sans-serif;
            color: #333;
            font-size: 12px;
        }

        .header {
            text-align: center;
            color: #203D2D;
            margin-bottom: 25px;
        }

        .gambar {
            text-align: center;
            margin-bottom: 20px;
        }

        .gambar img {
            width: 220px;
            height: auto;
        }

        .detail {
            width: 100%;
            border-collapse: collapse;
        }

        .detail td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .label {
            width: 35%;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>DETAIL PRODUK BENTO KOPI</h2>
        <p>Informasi Produk Makanan dan Minuman</p>
    </div>

    @if($gambarPath && file_exists($gambarPath))
        <div class="gambar">
            <img src="{{ $gambarPath }}" alt="Gambar {{ $menu->nama_menu }}">
        </div>
    @else
        <p style="text-align: center;">Gambar tidak tersedia</p>
    @endif

    <table class="detail">
        <tr>
            <td class="label">Nama Menu</td>
            <td>{{ $menu->nama_menu }}</td>
        </tr>
        <tr>
            <td class="label">Kategori</td>
            <td>{{ $menu->kategori }}</td>
        </tr>
        <tr>
            <td class="label">Deskripsi</td>
            <td>{{ $menu->deskripsi }}</td>
        </tr>
        <tr>
            <td class="label">Harga</td>
            <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td>{{ $menu->status_tersedia ? 'Tersedia' : 'Tidak Tersedia' }}</td>
        </tr>
    </table>

</body>
</html>