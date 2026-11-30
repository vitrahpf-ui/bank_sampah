<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $fillable = [
        'user_id',
        'role',
        'judul',
        'url',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
