<h1>Data Inventaris</h1>

<table border="1">
    <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Stok</th>
    </tr>

    @foreach ($data as $item)
    <tr>
        <td>{{ $item->kode_barang }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->kategori->nama }}</td>
        <td>{{ $item->stok }}</td>
    </tr>
    @endforeach
</table>