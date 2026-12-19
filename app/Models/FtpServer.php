<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FtpServer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'type',
        'description',
        'seed',
        'sort_order',
    ];

    protected $casts = [
        'seed' => 'boolean',
    ];
}
