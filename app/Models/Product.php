<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    /**
     * Relasi ke DetailTransaksi
     */
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'product_id');
    }

    /**
     * Kolom yang boleh diisi
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];

    /**
     * Cast tipe data
     */
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * Accessor: $product->image_url
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        // Jika file berada di public/
        return asset($this->image);

        // Untuk storage:
        // return Storage::url($this->image);
    }

    /**
     * Scope produk terbaru
     */
    public function scopeLatestFirst($query)
    {
        return $query->orderBy('id', 'desc');
    }

    /**
     * Mutator untuk name
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = is_string($value) ? trim($value) : $value;
    }
}
