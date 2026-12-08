<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'quote',
        'avatar',
        'rating',
        'seed',
        'sort_order',
    ];

    protected $casts = [
        'rating' => 'integer',
        'seed' => 'boolean',
    ];
}
