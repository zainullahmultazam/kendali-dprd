<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class SuratMasuk extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi mass assignment
     */
    protected $fillable = [
        'user_id',
        'nomor_surat',
        'perihal',
        'pengirim',
        'tanggal_surat',
        'tanggal_diterima',
        'file_scan',
        'status',
        'catatan',
    ];

    /**
     * Event: Saat data dibuat, otomatis isi user_id
     */
    protected static function booted()
    {
        static::creating(function ($model) {

            // Jika user_id tidak diisi oleh Form / Filament
            if (empty($model->user_id)) {
                $model->user_id = Auth::id(); // Set otomatis user yang login
            }
        });
    }

    /**
     * Relasi: Surat Masuk dimiliki oleh User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Surat Masuk memiliki banyak Disposisi
     */
    public function disposisis(): HasMany
    {
        return $this->hasMany(Disposisi::class);
    }
}
