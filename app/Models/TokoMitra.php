<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TokoMitra extends Model
{
    use HasFactory;

    protected $table = 'toko_mitra';
    protected $primaryKey = 'id_toko_mitra';

    protected $fillable = [
        'id_pengguna',
        'nama_toko',
        'alamat',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id_pengguna');
    }

    public function titipJual(): HasMany
    {
        return $this->hasMany(TitipJual::class, 'id_toko_mitra', 'id_toko_mitra');
    }
}
