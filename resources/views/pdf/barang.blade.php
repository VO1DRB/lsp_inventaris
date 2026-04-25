<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        body { font-family: sans-serif; }
    </style>
</head>
<body>

    <h2>Data Barang</h2>

    <p><strong>Kode:</strong> {{ $barang->kode_barang }}</p>
    <p><strong>Nama:</strong> {{ $barang->nama_barang }}</p>
    <p><strong>Deskripsi:</strong> {{ $barang->deskripsi_barang }}</p>
    <p><strong>Harga:</strong> Rp {{ number_format($barang->harga_barang, 0, ',', '.') }}</p>

</body>
</html>