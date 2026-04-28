<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',      
        'judul',        
        'deskripsi',    
        'link_github',  
        'thumbnail',    
        'kategori',     
        'nilai',       
        'jenis_porto',  
        'tools',        
        'teknologi',    
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}