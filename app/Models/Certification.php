<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'title',
        'issuer',
        'issue_date',
        'expire_date',
        'credential_url',
        'verification_status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expire_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

