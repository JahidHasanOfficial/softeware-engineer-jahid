<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    use HasFactory;

    protected $table = 'seo_meta';

    public $timestamps = false;

    protected $fillable = [
        'page',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];
}

