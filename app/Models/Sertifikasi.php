<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sertifikasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',           
        'nama_sertifikat',   
        'lembaga_penerbit',  
        'tanggal_terbit',    
        'nomor_sertifikat',  
        'file_sertifikat',  
        'deskripsi',         
        'tools',             
        'kategori',          
        'jurusan',           
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}