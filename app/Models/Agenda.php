<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
// WAJIB untuk auto-assign user_id
use Illuminate\Support\Facades\Auth;

class Agenda extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_kegiatan',
        'tanggal',
        'keterangan',
        'status',
    ];

    /**
     * Auto set user_id ketika Agenda dibuat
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
     * Relasi: Agenda dibuat oleh satu user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
