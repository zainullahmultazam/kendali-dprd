<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Agenda;
use App\Models\SuratMasuk;
use App\Models\Disposisi;
use App\Models\Notulensi; // ✅ Tambahkan ini

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function agendas(): HasMany
    {
        return $this->hasMany(Agenda::class);
    }

    public function suratMasuks(): HasMany
    {
        return $this->hasMany(SuratMasuk::class);
    }

    public function disposisisDikirim(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'user_id_pengirim');
    }

    /**
     * ✅ Relasi: Satu User bisa membuat banyak Notulensi
     */
    public function notulensis(): HasMany
    {
        return $this->hasMany(Notulensi::class);
    }
}
