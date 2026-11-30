<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setoran extends Model
{
    protected $table = 'setoran';

    protected $fillable = [
        'kode_transaksi',
        'nasabah_id',
        'petugas_id',
        'total_harga',
        'tanggal_setoran',
    ];

    protected $casts = [
        'total_harga' => 'integer',
        'tanggal_setoran' => 'datetime',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nasabah_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SetoranItem::class, 'setoran_id');
    }
}