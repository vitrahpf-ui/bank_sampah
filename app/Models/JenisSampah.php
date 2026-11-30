<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSampah extends Model
{
    protected $fillable = ['nama', 'satuan', 'harga', 'aktif', 'harga_diperbarui_at'];

    protected $casts = [
        'harga' => 'integer',
        'aktif' => 'boolean',
        'harga_diperbarui_at' => 'datetime',
    ];
}