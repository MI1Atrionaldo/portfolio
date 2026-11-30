<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'cover_image',
        'gallery_images',
        'author_id',
        'author_name',
        'is_published',
        'published_at',
        'views_count',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    /**
     * Relationship with Author (User)
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Scope for published articles
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Get Cover Image URL with fallback
     */
    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }

        return asset('assets/images/hero_tpq.jpg');
    }

    /**
     * Estimated reading time in minutes
     */
    public function getReadingTimeAttribute(): string
    {
        $words = str_word_count(strip_tags($this->content ?? ''));
        $minutes = max(1, (int) ceil($words / 180));
        return $minutes . ' menit baca';
    }

    /**
     * Formatted published date in Indonesian
     */
    public function getFormattedDateAttribute(): string
    {
        $date = $this->published_at ?? $this->created_at ?? now();
        return Carbon::parse($date)->locale('id')->translatedFormat('d F Y');
    }

    /**
     * Badge CSS class based on category
     */
    public function getCategoryBadgeClassAttribute(): string
    {
        return match ($this->category) {
            'Sejarah & Profil' => 'badge-cat-history',
            'Kegiatan TPQ' => 'badge-cat-activity',
            'Prestasi Santri' => 'badge-cat-achievement',
            'Kisah & Hikmah' => 'badge-cat-story',
            default => 'badge-cat-default',
        };
    }

    /**
     * Auto generate excerpt if not set
     */
    public function getCleanExcerptAttribute(): string
    {
        if (!empty($this->excerpt)) {
            return $this->excerpt;
        }

        return Str::limit(strip_tags($this->content), 140, '...');
    }

    /**
     * Increment views safely
     */
    public function recordView(): void
    {
        $this->increment('views_count');
    }
}
