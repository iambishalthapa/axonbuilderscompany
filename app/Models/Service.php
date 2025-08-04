<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services'; // Table name (optional if matches model name)

    protected $fillable = [
        'services_image',
        'services_title',
        'short_description',
        'written_description',
    ];
}
