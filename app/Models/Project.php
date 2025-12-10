<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'title',
        'slug',
        'short_description',
        'description',
        'project_url',
        'repo_url',
        'featured_media_id',
        'status',
        'start_date',
        'end_date',
        'budget',
        'is_published',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'is_published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function featuredMedia()
    {
        return $this->belongsTo(Media::class, 'featured_media_id');
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class);
    }

    public function contributors()
    {
        return $this->belongsToMany(User::class, 'project_contributors');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'project_tags');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'related', 'related_type', 'related_id')
            ->where('related_type', 'project');
    }
}

