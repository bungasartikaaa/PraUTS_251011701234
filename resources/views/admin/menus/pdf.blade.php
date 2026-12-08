
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Menu Bento Kopi</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #203D2D;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #203D2D;
            color: white;
        }

        .center {
            text-align: center;
        }

        .gambar {
            width: 65px;
            height: 65px;
        }

        .gambar img {
            width: 60px;
            height: 60px;
        }
    </style>
</head>

<body>

    <h2>LAPORAN MENU BENTO KOPI</h2>

    <p>Daftar Data Makanan dan Minuman</p>

    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th class="center">Gambar</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($menus as $menu)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td class="center gambar">
                        @php
                            $imagePath = public_path('images/' . $menu->gambar);
                        @endphp

                        @if($menu->gambar && file_exists($imagePath))
                            <img src="data:{{ mime_content_type($imagePath) }};base64,{{ base64_encode(file_get_contents($imagePath)) }}">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $menu->nama_menu }}</td>
                    <td>{{ $menu->kategori }}</td>
                    <td>{{ $menu->deskripsi }}</td>

                    <td>
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $menu->status_tersedia ? 'Tersedia' : 'Tidak Tersedia' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Belum ada data menu.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
