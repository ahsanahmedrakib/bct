<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoverageArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'region',
        'name',
        'seed',
        'sort_order',
    ];

    protected $casts = [
        'seed' => 'boolean',
    ];
}
