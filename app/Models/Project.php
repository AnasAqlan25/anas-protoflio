<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'summary', 'description', 'image', 'project_url', 'github_url', 'technologies', 'is_featured', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['technologies' => 'array', 'is_featured' => 'boolean', 'is_published' => 'boolean'];
    }

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::url($this->image) : null;
    }
}
