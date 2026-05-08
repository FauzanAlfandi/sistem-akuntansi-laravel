<!-- resources/views/buku_besar/index.blade.php -->

<h2>Data Buku Besar</h2>

<a href="{{ route('buku_besar.create') }}">Tambah Data</a>

</table><a href="/" class="btn btn-secondary mb-3">
    Kembali ke Dashboard
</a>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>No Ref</th>
        <th>Debit</th>
        <th>Kredit</th>
        <th>Saldo</th>
    </tr>

    @foreach($buku_besar as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->tanggal }}</td>
        <td>{{ $item->no_ref }}</td>
        <td>{{ $item->debit }}</td>
        <td>{{ $item->kredit }}</td>
        <td>{{ $item->saldo }}</td>
    </tr>
    @endforeach
