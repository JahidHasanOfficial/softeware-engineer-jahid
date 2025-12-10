<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'filename',
        'filepath',
        'mime',
        'size',
        'alt_text',
        'type',
    ];

    protected $casts = [
        'size' => 'integer',
        'uploaded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'featured_media_id');
    }

    public function projectImages()
    {
        return $this->hasMany(ProjectImage::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class, 'client_media_id');
    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'featured_media_id');
    }

    public function gallery()
    {
        return $this->hasMany(Gallery::class);
    }
}

