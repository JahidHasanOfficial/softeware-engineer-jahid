<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'email',
        'name',
        'is_confirmed',
    ];

    protected $casts = [
        'is_confirmed' => 'boolean',
        'subscribed_at' => 'datetime',
    ];
}

