<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'id_role',
        'nama_lengkap',
        'email',
        'kata_sandi',
        'no_hp',
        'name',     // Compatibility alias for Breeze
        'password', // Compatibility alias for Breeze
    ];

    protected $hidden = [
        'kata_sandi',
        'password',
        'remember_token',
    ];

    protected static function booted(): void
    {
        static::creating(function ($user) {
            if (empty($user->id_role)) {
                $user->id_role = 3; // Default ke role Pelanggan
            }
            if (empty($user->no_hp)) {
                $user->no_hp = '-';
            }
        });
    }

    protected function casts(): array
    {
        return [
            'kata_sandi' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }

    public function getAuthPassword(): string
    {
        return $this->kata_sandi ?? $this->attributes['kata_sandi'] ?? '';
    }

    // Accessor & Mutator for compatibility with standard Laravel Breeze 'name'
    public function getNameAttribute(): ?string
    {
        return $this->attributes['nama_lengkap'] ?? null;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['nama_lengkap'] = $value;
    }

    // Accessor & Mutator for compatibility with standard Laravel Breeze 'password'
    public function getPasswordAttribute(): ?string
    {
        return $this->attributes['kata_sandi'] ?? null;
    }

    public function setPasswordAttribute($value): void
    {
        $this->attributes['kata_sandi'] = $value;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function isOwner(): bool
    {
        return $this->role?->nama === 'owner';
    }

    public function isMitra(): bool
    {
        return $this->role?->nama === 'mitra';
    }

    public function isPelanggan(): bool
    {
        return $this->role?->nama === 'pelanggan';
    }

    public function tokoMitra(): HasOne
    {
        return $this->hasOne(TokoMitra::class, 'id_pengguna', 'id_pengguna');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna', 'id_pengguna');
    }
}
