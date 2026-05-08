<!-- resources/views/jurnal_umum/index.blade.php -->

<h2>Data Jurnal Umum</h2>

<a href="{{ route('jurnal_umum.create') }}">Tambah Data</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>No Jurnal</th>
        <th>Tanggal</th>
        <th>Tipe</th>
        <th>Status</th>
    </tr>

    @foreach($jurnal as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->no_jurnal }}</td>
        <td>{{ $item->tanggal }}</td>
        <td>{{ $item->tipe }}</td>
        <td>{{ $item->status }}</td>
    </tr>
    @endforeach
</table>

<a href="/" class="btn btn-secondary mb-3">
    Kembali ke Dashboard
</a>

<br>