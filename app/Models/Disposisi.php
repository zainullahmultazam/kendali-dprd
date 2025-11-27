<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disposisi extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara mass assignment.
     */
    protected $fillable = [
        'surat_masuk_id',
        'user_id_pengirim',
        'tujuan',
        'isi_disposisi',
        'catatan',
        'status',
    ];

    /**
     * Relasi: Disposisi ini milik satu Surat Masuk.
     */
    public function suratMasuk(): BelongsTo
    {
        return $this->belongsTo(SuratMasuk::class);
    }

    /**
     * Relasi: Disposisi ini dikirim oleh satu User (Pengirim).
     */
    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id_pengirim');
    }
}
