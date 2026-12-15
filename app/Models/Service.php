<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'tagline',
        'icon',
        'thumbnail',
        'description',
        'highlights',
        'deliverables',
        'technologies',
        'starting_price',
        'currency',
        'estimated_days',
        'is_featured',
        'is_active',
        'sort_order',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'deliverables' => 'array',
            'technologies' => 'array',
            'starting_price' => 'decimal:2',
            'estimated_days' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function pricingPlans(): HasMany
    {
        return $this->hasMany(PricingPlan::class);
    }

    public function activePricingPlans(): HasMany
    {
        return $this->pricingPlans()->where('is_active', true);
    }

    public function packageItems(): HasMany
    {
        return $this->hasMany(ServicePackageItem::class);
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(
            ServicePackage::class,
            'service_package_items',
            'service_id',
            'service_package_id'
        )->withPivot([
            'id',
            'pricing_plan_id',
            'quantity',
            'custom_price',
            'notes',
            'sort_order',
        ])->withTimestamps();
    }
}
