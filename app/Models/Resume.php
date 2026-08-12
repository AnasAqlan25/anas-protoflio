<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'published', 'content'];

    protected $casts = [
        'published' => 'boolean',
        'content' => 'array',
    ];

    protected $appends = [];

    protected $hidden = [];

    // allow profile image and resume pdf
    protected $attributes = [];
}
