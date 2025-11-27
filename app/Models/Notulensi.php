<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Notulensi extends Model
{
    use HasFactory;

    // Jika tabelnya bernama "notulensis", kamu bisa pakai ini:
    protected $table = 'notulensis';

    protected $fillable = [
        'user_id',
        'judul_rapat',
        'tanggal_rapat',
        'lokasi_rapat',
        'isi_notulensi',
        'file_lampiran',
    ];

    /**
     * Event: Saat membuat Notulensi baru,
     * otomatis isi user_id dengan ID user yang login
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->user_id)) {
                $model->user_id = Auth::id();
            }
        });
    }

    /**
     * Relasi: Notulensi dibuat oleh seorang User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
