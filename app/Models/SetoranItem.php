<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SetoranItem extends Model
{
    protected $table = 'setoran_items';

    protected $fillable = [
        'setoran_id',
        'jenis_sampah_id',
        'berat_kg',
        'harga_satuan',
        'subtotal',
    ];

    protected $casts = [
        'berat_kg' => 'decimal:2',
        'harga_satuan' => 'integer',
        'subtotal' => 'integer',
    ];

    public function setoran(): BelongsTo
    {
        return $this->belongsTo(Setoran::class, 'setoran_id');
    }

    public function jenisSampah(): BelongsTo
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }
}