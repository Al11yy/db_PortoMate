<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('portofolios', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
        $table->string('judul'); 
        $table->text('deskripsi'); 
        $table->string('link_github')->nullable(); 
        $table->string('thumbnail')->nullable(); 
        $table->enum('kategori', ['Web Development', 'Mobile App', 'Data Science', 'Machine Learning', 'Game Development', 'Lainnya']); 
        $table->enum('nilai', ['A', 'B', 'C', 'D']); 
        $table->string('jenis_porto'); 
        $table->string('tools'); 
        $table->string('teknologi'); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portofolios');
    }
};
