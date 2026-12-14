<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Produk - Azka Syahmi Ramadhan Store</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        h2, p { text-align: center; margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; vertical-align: middle; }
        th { background-color: #f2f2f2; }
        .produk-img { width: 65px; height: 48px; object-fit: cover; display: block; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA PRODUK TOKO</h2>
    <p><strong>Azka Syahmi Ramadhan Store</strong> | NIM: 251011700012</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Produk</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produks as $i => $item)
                @php
                    $raw = ltrim(trim((string) $item->gambar), '/');
                    $candidates = array_filter([
                        $raw !== '' ? public_path($raw) : null,
                        $raw !== '' ? public_path('images/' . $raw) : null,
                        $raw !== '' ? public_path('images/' . basename($raw)) : null,
                        $raw !== '' ? storage_path('app/public/' . $raw) : null,
                        $raw !== '' ? storage_path('app/public/produk/' . basename($raw)) : null,
                    ]);

                    $fullPath = null;
                    foreach ($candidates as $p) {
                        if (file_exists($p) && is_file($p)) {
                            $fullPath = $p;
                            break;
                        }
                    }

                    $imgSrc = null;
                    if ($fullPath) {
                        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                        $mimeMap = [
                            'jpg'  => 'image/jpeg',
                            'jpeg' => 'image/jpeg',
                            'png'  => 'image/png',
                            'webp' => 'image/webp',
                            'gif'  => 'image/gif',
                        ];
                        $mime = $mimeMap[$ext] ?? 'image/jpeg';
                        $base64 = base64_encode(file_get_contents($fullPath));
                        $imgSrc = "data:{$mime};base64,{$base64}";
                    }
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->id_produk }}</td>
                    <td>
                        @if($imgSrc)
                            <img src="{{ $imgSrc }}" alt="{{ $item->nama_produk }}" class="produk-img">
                        @else
                            <span>No Image</span>
                        @endif
                    </td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->stok }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>