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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Nama kategori (harus unik)
            $table->string('slug')->unique(); // Slug untuk URL yang ramah SEO
            
            // Kolom untuk mendukung kategori berjenjang (parent/child)
            $table->foreignId('parent_id')
                  ->nullable() // Bisa NULL jika kategori utama (parent)
                  ->constrained('categories') // Mengacu pada tabel 'categories' itu sendiri
                  ->onDelete('cascade'); // Jika parent dihapus, child juga dihapus
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};