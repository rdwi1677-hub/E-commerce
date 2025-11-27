<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'nama_customer',
        'grand_total',
        'payment_method',
        'pph',
        'discount',
        'jenis_discount', // 'rupiah' or 'persen'
        'before_discount',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'grand_total' => 'decimal:2',
        'pph' => 'decimal:2',
        'discount' => 'decimal:2',
        'before_discount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function detail(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }
}
