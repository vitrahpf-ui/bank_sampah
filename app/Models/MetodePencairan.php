<?php

namespace App\Models;

use App\Models\PenarikanSaldo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodePencairan extends Model
{
    protected $table = 'metode_pencairans';

    protected $fillable = [
        'nama',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function penarikanSaldos(): HasMany
    {
        return $this->hasMany(PenarikanSaldo::class, 'metode_pencairan_id');
    }
}
