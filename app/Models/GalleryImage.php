<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    // Allow mass assignment on these fields
    protected $fillable = [
        'category_id',
        'image_path',   // example, change or add your actual columns here
        // add more fields if you have any like 'title', 'description' etc.
    ];

    public function category()
    {
        return $this->belongsTo(GalleryCategory::class, 'category_id');
    }
}
