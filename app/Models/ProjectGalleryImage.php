<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectGalleryImage extends Model
{
    use HasFactory;

    protected $fillable = ['project_item_id', 'image', 'sort_order'];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_item_id');
    }
}
