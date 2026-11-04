<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenjualan extends Model
{
    protected $table = 'detailPenjualan';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_penjualan',
        'id_produk',
        'harga_jual'
    ];

    public function produk (): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk','id_produk');
    }

    public function penjualan (): BelongsTo
    {
        return $this->belongsTo(penjualan::class, 'id_penjualan','id_penjualan');
    }
}
