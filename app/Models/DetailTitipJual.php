<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTitipJual extends Model
{
    use HasFactory;

    protected $table = 'detail_titip_jual';
    protected $primaryKey = 'id_detail_titip_jual';

    protected $fillable = [
        'id_titip_jual',
        'id_produk',
        'stok_awal',
        'stok_sisa',
        'stok_retur',
        'stok_terjual',
    ];

    protected function casts(): array
    {
        return [
            'stok_awal' => 'integer',
            'stok_sisa' => 'integer',
            'stok_retur' => 'integer',
            'stok_terjual' => 'integer',
        ];
    }

    public function titipJual(): BelongsTo
    {
        return $this->belongsTo(TitipJual::class, 'id_titip_jual', 'id_titip_jual');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
