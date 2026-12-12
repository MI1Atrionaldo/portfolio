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
        'price',
        'promo_price',
        'is_for_sale',
        'is_free_for_santri',
        'cover_image',
        'total_pages',
        'download_count',
        'views_count',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_for_sale' => 'boolean',
        'is_free_for_santri' => 'boolean',
        'price' => 'integer',
        'promo_price' => 'integer',
        'total_pages' => 'integer',
        'download_count' => 'integer',
        'views_count' => 'integer',
    ];

    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    public function orders()
    {
        return $this->hasMany(MaterialOrder::class);
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : null;
    }

    public function getEffectivePriceAttribute(): int
    {
        if ($this->promo_price !== null && $this->promo_price > 0 && $this->promo_price < $this->price) {
            return (int) $this->promo_price;
        }
        return (int) $this->price;
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedPromoPriceAttribute(): ?string
    {
        return ($this->promo_price && $this->promo_price > 0)
            ? 'Rp ' . number_format($this->promo_price, 0, ',', '.')
            : null;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->price > 0 && $this->promo_price !== null && $this->promo_price > 0 && $this->promo_price < $this->price) {
            return (int) round((($this->price - $this->promo_price) / $this->price) * 100);
        }
        return null;
    }

    public function isPdf(): bool
    {
        if (!$this->file_path) return false;
        return strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION)) === 'pdf';
    }

    /**
     * Cek apakah materi/modul ini dapat diakses dan diunduh oleh user atau token tertentu.
     */
    public function isAccessibleBy(?User $user, ?string $token = null): bool
    {
        // 1. Jika bukan barang berbayar (gratis untuk semua)
        if (!$this->is_for_sale && ($this->price == 0 || $this->price === null)) {
            return true;
        }

        // 2. Admin selalu punya akses penuh
        if ($user && $user->isAdmin()) {
            return true;
        }

        // 3. Santri aktif / resmi mendapat akses GRATIS jika is_free_for_santri = true
        if ($user && $this->is_free_for_santri) {
            // Cek apakah punya relasi student terdaftar atau role santri
            if ($user->student || $user->isSantri()) {
                return true;
            }
        }

        // 4. Pembeli umum yang sudah membayar (dicek via token pesanan lunas)
        if ($token) {
            $isPaidOrder = MaterialOrder::where('learning_material_id', $this->id)
                ->where('access_token', $token)
                ->where('payment_status', 'paid')
                ->exists();

            if ($isPaidOrder) {
                return true;
            }
        }

        return false;
    }
}
