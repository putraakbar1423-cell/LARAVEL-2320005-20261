<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokProduk extends Model
{
    protected $table = 'stok_produk';

    protected $fillable = [
        'produk_id',
        'jumlah_stok',
    ];

    protected $casts = [
        'jumlah_stok' => 'integer',
    ];

    /**
     * Get the product this stock belongs to
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
