<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_title',
        'tagline',
        'logo',
        'resume_file',
        'primary_email',
        'phone',
        'address',
        'footer_text',
        'timezone',
    ];

    protected $casts = [
        'timezone' => 'string',
    ];
}

