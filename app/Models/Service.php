<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'link', 'show_on_homepage', 'image', 'icon', 'seed', 'sort_order'];

    protected $casts = [
        'show_on_homepage' => 'boolean',
        'seed' => 'boolean',
    ];
}
