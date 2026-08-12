<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumeEntry extends Model
{
    use HasFactory;

    protected $fillable = ['resume_template_id', 'title', 'published', 'content', 'profile_image', 'resume_pdf'];

    protected $casts = [
        'content' => 'array',
        'published' => 'boolean',
    ];

    public function template()
    {
        return $this->belongsTo(ResumeTemplate::class, 'resume_template_id');
    }
}
