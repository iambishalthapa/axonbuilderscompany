<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = [
        'title',
        'type',
        'location',
        'expiry_date',
        'minimum_qualifications',
        'description',
        'responsibilities',
        'others',
    ];
}
