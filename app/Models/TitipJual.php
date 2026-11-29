<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TitipJual extends Model
{
    use HasFactory;

    protected $table = 'titip_jual';
    protected $primaryKey = 'id_titip_jual';

    protected $fillable = [
        'id_toko_mitra',
        'kode_nota',
        'total_setoran_owner',
        'total_komisi_mitra',
        'status_nota',
    ];

    protected function casts(): array
    {
        return [
            'total_setoran_owner' => 'decimal:2',
            'total_komisi_mitra' => 'decimal:2',
        ];
    }

    public function tokoMitra(): BelongsTo
    {
        return $this->belongsTo(TokoMitra::class, 'id_toko_mitra', 'id_toko_mitra');
    }

    public function detailTitipJual(): HasMany
    {
        return $this->hasMany(DetailTitipJual::class, 'id_titip_jual', 'id_titip_jual');
    }
}
