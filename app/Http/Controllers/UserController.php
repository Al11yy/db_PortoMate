<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Menampilkan data profil lengkap siswa yang sedang login.
     * Dipanggil oleh: GET /api/profile
     */
    public function show()
    {
        // Mengambil user yang sedang login lewat token
        $user = Auth::user(); 
        
        return response()->json($user);
    }

    /**
     * Memperbarui data detail profil siswa.
     * Dipanggil oleh: PUT /api/profile/update
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi data yang masuk dari Expo/Postman
        $validated = $request->validate([
            'name'           => 'sometimes|string|max:255',
            'nis'            => 'sometimes|string|unique:users,nis,' . $user->id, 
            'tempat_lahir'   => 'sometimes|string',
            'tanggal_lahir'  => 'sometimes|date',
            'agama'          => 'sometimes|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'jenis_kelamin'  => 'sometimes|in:Laki-laki,Perempuan',
            'alamat'         => 'sometimes|string',
            'sosmed'         => 'sometimes|string',
        ]);

        // Simpan perubahan ke database
        $user->update($validated);

        return response()->json([
            'message' => 'Profil berhasil diperbarui!',
            'user'    => $user
        ]);
    }
}