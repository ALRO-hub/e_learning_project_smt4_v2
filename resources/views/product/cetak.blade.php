<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Produk</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .title { text-align: center; margin-bottom: 20px; font-size: 18px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #333; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="title">LAPORAN DATA PRODUK</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 25%">Nama Produk</th>
                <th style="width: 35%">Deskripsi</th>
                <th style="width: 15%">Harga</th>
                <th style="width: 10%">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($product as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->descriptions }}</td>
                    <td>{{ $item->format_price }}</td>
                    <td>{{ $item->stock }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>