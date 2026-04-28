<?php

namespace App\Http\Controllers;

use App\Models\Sertifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CertificationController extends Controller
{
    public function index()
    {
        return response()->json(Sertifikasi::where('user_id', Auth::id())->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sertifikat' => 'required|string',
            'lembaga_penerbit' => 'required|string',
            'tanggal_terbit' => 'required|date',
            'nomor_sertifikat' => 'required|string|unique:sertifikasis,nomor_sertifikat',
            'file_sertifikat' => 'nullable|string',
            'deskripsi' => 'required|string',
            'tools' => 'required|string',
            'kategori' => 'required|in:Nasional,Internasional,BNSP',
            'jurusan' => 'required|in:RPL,TKJ,DKV',
        ]);

        $validated['user_id'] = Auth::id();
        $data = Sertifikasi::create($validated);

        return response()->json([
            'message' => 'Data Sertifikat berhasil disimpan!',
            'data' => $data
        ], 201);
    }

    public function show($id)
    {
        return response()->json(Sertifikasi::where('user_id', Auth::id())->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $sertifikasi = Sertifikasi::where('user_id', Auth::id())->findOrFail($id);
        
        $request->validate([
            'nomor_sertifikat' => 'sometimes|unique:sertifikasis,nomor_sertifikat,' . $id,
            'kategori' => 'sometimes|in:Nasional,Internasional,BNSP',
            'jurusan' => 'sometimes|in:RPL,TKJ,DKV',
        ]);

        $sertifikasi->update($request->all());

        return response()->json([
            'message' => 'Data Sertifikat diperbarui!',
            'data' => $sertifikasi
        ]);
    }

    public function destroy($id)
    {
        $sertifikasi = Sertifikasi::where('user_id', Auth::id())->findOrFail($id);
        $sertifikasi->delete();

        return response()->json(['message' => 'Data berhasil dihapus!']);
    }
}