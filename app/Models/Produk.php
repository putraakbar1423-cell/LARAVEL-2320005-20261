<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'deskripsi',
        'harga',
        'kategori_id',
        'satuan_id',
        'gambar',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    /**
     * Get the category of this product
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Get the unit of this product
     */
    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

    /**
     * Get the stock for this product (1:1 relation)
     */
    public function stok(): HasOne
    {
        return $this->hasOne(StokProduk::class, 'produk_id');
    }

    /**
     * Append full image URL to JSON response
     */
    protected $appends = ['gambar_url'];

    public function getGambarUrlAttribute(): ?string
    {
        if (!$this->gambar) {
            return null;
        }
        return url('storage/produk/' . $this->gambar);
    }
}
