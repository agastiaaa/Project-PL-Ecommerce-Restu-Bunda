<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'nama_produk',
        'gambar',
        'deskripsi',
        'harga_retail',
        'harga_setor',
        'komisi_mitra',
        'stok_gudang',
    ];

    protected $casts = [
        'harga_retail' => 'decimal:2',
        'harga_setor' => 'decimal:2',
        'komisi_mitra' => 'decimal:2',
        'stok_gudang' => 'integer',
    ];

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }

    public function detailTitipJual(): HasMany
    {
        return $this->hasMany(DetailTitipJual::class, 'id_produk', 'id_produk');
    }
}
