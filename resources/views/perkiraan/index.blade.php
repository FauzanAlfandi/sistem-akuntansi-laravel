@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Data Perkiraan / Chart of Account</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <a href="/" class="btn btn-secondary mb-3">
        Kembali ke Dashboard
    </a>

    <br>
    <a href="{{ route('perkiraan.create') }}">+ Tambah Data</a>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Posisi Normal</th>
                <th>Parent</th>
                <th>Level</th>
                <th>Detail</th>
                <th>Aktif</th>
                <th>Saldo Awal</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perkiraans as $no => $p)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->tipe }}</td>
                <td>{{ $p->posisi_normal }}</td>
                <td>{{ $p->parent?->nama ?? '-' }}</td>
                <td>{{ $p->level }}</td>
                <td>{{ $p->is_detail ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $p->is_active ? 'Ya' : 'Tidak' }}</td>
                <td>{{ number_format($p->saldo_awal, 2, ',', '.') }}</td>
                <td>{{ $p->keterangan }}</td>
                <td>
                    <a href="{{ route('perkiraan.edit', $p->id) }}">Edit</a>
                    |
                    <form action="{{ route('perkiraan.destroy', $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
