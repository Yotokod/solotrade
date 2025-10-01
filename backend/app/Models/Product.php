<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sku', 'name', 'slug', 'description', 'description_long',
        'category_id', 'brand_id', 'model', 'tags', 'attributes',
        'price_retail', 'price_reseller', 'price_promo', 'promo_start', 'promo_end',
        'currency', 'cost_price', 'weight', 'length', 'width', 'height',
        'weight_unit', 'dimension_unit', 'barcode', 'ean', 'upc', 'isbn',
        'track_stock', 'track_by', 'low_stock_threshold', 'optimal_stock_level',
        'max_stock_level', 'meta_title', 'meta_description', 'meta_keywords',
        'status', 'is_featured', 'is_new', 'allow_backorder', 'meta',
    ];

    protected $casts = [
        'tags' => 'array',
        'attributes' => 'array',
        'meta_keywords' => 'array',
        'meta' => 'array',
        'price_retail' => 'decimal:2',
        'price_reseller' => 'decimal:2',
        'price_promo' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'weight' => 'decimal:3',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'track_stock' => 'boolean',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'allow_backorder' => 'boolean',
        'promo_start' => 'datetime',
        'promo_end' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function stockLevels()
    {
        return $this->hasMany(StockLevel::class);
    }

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Get primary image
     */
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Get total available stock across all warehouses
     */
    public function getTotalStockAttribute()
    {
        return $this->stockLevels()->sum('quantity_available');
    }

    /**
     * Check if product is in stock
     */
    public function isInStock(): bool
    {
        if (!$this->track_stock) {
            return true;
        }
        
        return $this->getTotalStockAttribute() > 0;
    }

    /**
     * Check if stock is low
     */
    public function isLowStock(): bool
    {
        if (!$this->track_stock) {
            return false;
        }
        
        return $this->getTotalStockAttribute() <= $this->low_stock_threshold;
    }

    /**
     * Get current price (considering promo)
     */
    public function getCurrentPriceAttribute()
    {
        if ($this->price_promo && $this->isPromoActive()) {
            return $this->price_promo;
        }
        
        return $this->price_retail;
    }

    /**
     * Check if promo is active
     */
    public function isPromoActive(): bool
    {
        if (!$this->price_promo) {
            return false;
        }
        
        $now = now();
        
        if ($this->promo_start && $now->lt($this->promo_start)) {
            return false;
        }
        
        if ($this->promo_end && $now->gt($this->promo_end)) {
            return false;
        }
        
        return true;
    }

    /**
     * Scope active products
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
