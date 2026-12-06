<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dompet extends Model
{
    protected $table = 'dompet';

    protected $fillable = [
        'nama',
        'saldo_awal',
    ];

    protected $casts = [
        'saldo_awal' => 'decimal:2',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'dompet_id');
    }
}
