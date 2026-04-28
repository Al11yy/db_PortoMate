<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortfolioController extends Controller
{
    
    public function index()
    {
        return response()->json(Portofolio::where('user_id', Auth::id())->get());
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'required|string',
            'link_github' => 'nullable|string',
            'thumbnail' => 'nullable|string',
            'kategori' => 'required|in:Web Development,Mobile App,Data Science,Machine Learning,Game Development,Lainnya',
            'nilai' => 'required|in:A,B,C,D',
            'jenis_porto' => 'required|string',
            'tools' => 'required|string',
            'teknologi' => 'required|string',
        ]);

        $validated['user_id'] = Auth::id();
        $data = Portofolio::create($validated);

        return response()->json([
            'message' => 'Data Portofolio berhasil ditambahkan!',
            'data' => $data
        ], 201);
    }

        public function show($id)
    {
        $porto = Portofolio::where('user_id', Auth::id())->findOrFail($id);
        return response()->json($porto);
    }

   
    public function update(Request $request, $id)
    {
        $porto = Portofolio::where('user_id', Auth::id())->findOrFail($id);
        
        $validated = $request->validate([
            'kategori' => 'sometimes|in:Web Development,Mobile App,Data Science,Machine Learning,Game Development,Lainnya',
            'nilai' => 'sometimes|in:A,B,C,D',
            
        ]);

        $porto->update($request->all());

        return response()->json([
            'message' => 'Data Portofolio diperbarui!',
            'data' => $porto
        ]);
    }

    // [DELETE] Hapus data
    public function destroy($id)
    {
        $porto = Portofolio::where('user_id', Auth::id())->findOrFail($id);
        $porto->delete();

        return response()->json(['message' => 'Data berhasil dihapus!']);
    }
}