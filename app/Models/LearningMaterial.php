<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'level',
        'summary',
        'content',
        'media_type',
        'file_path',
        'external_url',
        'badge_icon',
        'color_theme',
        'views_count',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'views_count' => 'integer',
    ];

    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }
}
