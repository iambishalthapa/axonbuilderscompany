<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'project_image',
        'feature_project_title',
        'feature_project_description',
        'written_description',
        'card_position', 
        'project_date',
        'address',

    ];
     protected $casts = [
        'project_date' => 'date', // ✅ This fixes the format() error
    ];

    public function featureImages()
    {
        return $this->hasMany(ProjectFeatureImage::class);
    }
}
