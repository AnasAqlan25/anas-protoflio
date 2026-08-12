<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumeTemplate extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'structure'];

    protected $casts = [
        'structure' => 'array',
    ];
}
