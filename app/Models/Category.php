<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
    ];
    
    // Relasi: Kategori ini memiliki satu kategori induk (parent)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Relasi: Kategori ini dapat memiliki banyak subkategori (children)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Relasi: Kategori ini memiliki banyak produk (asumsi Anda punya Model Product)
    public function products()
    {
        return $this->hasMany(Product::class); 
    }
    
    // Metode untuk mendapatkan kategori utama (parents)
    public static function mainCategories()
    {
        return self::whereNull('parent_id')->orderBy('name')->get();
    }
}