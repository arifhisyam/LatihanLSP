<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan';
    public $timestamps = false;

    protected $fillable = [
        'id_pelanggan',
        'id_user',
        'no_nota',
        'tgl_penjualan',
        'keterangan'
    ];

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class,'id_penjualan','id_penjualan');
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan','id_pelanggan');
    }


}
