<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'user_id',
        'kategori_id',
        'dompet_id',
        'nominal',
        'tanggal',
        'keterangan',
        'bukti_transaksi',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal' => 'date:Y-m-d',
    ];

    protected $appends = [
        'bukti_url',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function dompet(): BelongsTo
    {
        return $this->belongsTo(Dompet::class, 'dompet_id');
    }

    public function getBuktiUrlAttribute(): ?string
    {
        if (!$this->bukti_transaksi) {
            return null;
        }

        return Storage::disk('public')->url($this->bukti_transaksi);
    }
}
