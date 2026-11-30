<?php

namespace App\Models;

use App\Models\MetodePencairan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenarikanSaldo extends Model
{
    protected $table = 'penarikan_saldos';

    protected $fillable = [
        'nasabah_id',
        'metode_pencairan_id',
        'nomor_akun',
        'nominal',
        'status',
        'bukti_transfer',
        'catatan',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nasabah_id');
    }

    public function metodePencairan(): BelongsTo
    {
        return $this->belongsTo(MetodePencairan::class, 'metode_pencairan_id');
    }
}
