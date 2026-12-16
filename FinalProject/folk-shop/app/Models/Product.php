<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'store_id',
        'category_id',
        'sku',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'original_price',
        'stock',
        'weight_grams',
        'image',
        'is_flash_sale',
        'is_active',
        'sold_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'original_price' => 'decimal:2',
            'stock' => 'integer',
            'weight_grams' => 'integer',
            'is_flash_sale' => 'boolean',
            'is_active' => 'boolean',
            'sold_count' => 'integer',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function scopeActive($query)
    {
        return $query->where('products.is_active', true)
            ->whereHas('store', fn ($q) => $q->where('status', 'active'))
            ->whereHas('category', fn ($q) => $q->where('is_active', true));
    }

    public function scopeFlashSale($query)
    {
        return $query->where('products.is_flash_sale', true);
    }

    public function getDiscountPercentAttribute(): int
    {
        if (! $this->original_price || (float) $this->original_price <= (float) $this->price) {
            return 0;
        }

        return (int) round((1 - ((float) $this->price / (float) $this->original_price)) * 100);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        return asset('uploads/products/default-product.svg');
    }

    public function getRatingAverageAttribute(): float
    {
        if (array_key_exists('reviews_avg_rating', $this->attributes)) {
            return round((float) ($this->attributes['reviews_avg_rating'] ?? 0), 1);
        }

        return round((float) ($this->reviews()->avg('rating') ?? 0), 1);
    }

    public function getReviewTotalAttribute(): int
    {
        if (array_key_exists('reviews_count', $this->attributes)) {
            return (int) $this->attributes['reviews_count'];
        }

        return $this->reviews()->count();
    }
}
