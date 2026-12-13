<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Satuan extends Model
{
    protected $table = 'satuan';

    protected $fillable = [
        'nama_satuan',
    ];

    /**
     * Get all products with this unit
     */
    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'satuan_id');
    }
}
