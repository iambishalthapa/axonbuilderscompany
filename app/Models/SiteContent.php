<?php

// app/Models/SiteContent.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    protected $fillable = ['impact_stats', 'team', 'contact', 'social_links'];

    protected $casts = [
        'impact_stats' => 'array',
        'team' => 'array',
        'contact' => 'array',
        'social_links' => 'array',
    ];
}
