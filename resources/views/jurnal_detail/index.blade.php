<!-- resources/views/jurnal_detail/index.blade.php -->

<h2>Data Jurnal Detail</h2>

<a href="{{ route('jurnal_detail.create') }}">Tambah Data</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Jurnal ID</th>
        <th>Perkiraan ID</th>
        <th>Debit</th>
        <th>Kredit</th>
    </tr>

    @foreach($jurnal_detail as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->jurnal_id }}</td>
        <td>{{ $item->perkiraan_id }}</td>
        <td>{{ $item->debit }}</td>
        <td>{{ $item->kredit }}</td>
    </tr>
    @endforeach
</table>

<a href="/" class="btn btn-secondary mb-3">
    Kembali ke Dashboard
</a>

<br>