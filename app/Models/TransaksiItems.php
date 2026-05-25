<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiItems extends Model
{
    // BARIS INI WAJIB ADA AGAR DATA TIDAK DIBUANG LARAVEL
    protected $guarded = ['id'];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function varian()
    {
        return $this->belongsTo(VarianProduk::class, 'nomor_sku', 'nomor_sku');
    }
}
