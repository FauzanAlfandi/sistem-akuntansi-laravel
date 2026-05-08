<?php

namespace App\Http\Controllers;

use App\Models\BukuBesar;
use Illuminate\Http\Request;

class BukuBesarController extends Controller
{
    // Tampilkan semua buku besar
    public function index()
    {
        $bukuBesar = BukuBesar::with(['perkiraan', 'jurnalDetail'])->get();
        return response()->json($bukuBesar);
    }

    // Tampilkan form buat create (untuk API biasanya tidak dipakai)
    public function create()
    {
        return response()->json(['message' => 'Gunakan method store untuk menambah data']);
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'perkiraan_id' => 'required|exists:perkiraan,id',
            'tanggal' => 'required|date',
            'no_ref' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'debit' => 'required|numeric',
            'kredit' => 'required|numeric',
            'saldo' => 'required|numeric',
            'jurnal_detail_id' => 'required|exists:jurnal_detail,id',
            'posisi' => 'required|in:debit,kredit',
        ]);

        $bukuBesar = BukuBesar::create($validated);

        return response()->json($bukuBesar, 201);
    }

    // Tampilkan satu data
    public function show(BukuBesar $bukuBesar)
    {
        $bukuBesar->load(['perkiraan', 'jurnalDetail']);
        return response()->json($bukuBesar);
    }

    // Form edit (untuk API biasanya tidak dipakai)
    public function edit(BukuBesar $bukuBesar)
    {
        return response()->json(['message' => 'Gunakan method update untuk mengubah data']);
    }

    // Update data
    public function update(Request $request, BukuBesar $bukuBesar)
    {
        $validated = $request->validate([
            'perkiraan_id' => 'sometimes|exists:perkiraan,id',
            'tanggal' => 'sometimes|date',
            'no_ref' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'debit' => 'sometimes|numeric',
            'kredit' => 'sometimes|numeric',
            'saldo' => 'sometimes|numeric',
            'jurnal_detail_id' => 'sometimes|exists:jurnal_detail,id',
            'posisi' => 'sometimes|in:debit,kredit',
        ]);

        $bukuBesar->update($validated);

        return response()->json($bukuBesar);
    }

    // Hapus data
    public function destroy(BukuBesar $bukuBesar)
    {
        $bukuBesar->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}