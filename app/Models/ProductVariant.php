<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'price',
        'professional_price',
        'compare_price',
        'stock',
        'is_active',
        'weight_unit',
        'weight',
        'discounted_price',
    ];


    protected $casts = [
        'price' => 'decimal:2',
        'professional_price' => 'decimal:2',
        'discounted_price' => 'decimal:2',
        'stock' => 'integer',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helper: Check if the variant is in stock
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    // Helper: Get the final price (discounted or regular)
    public function getFinalPrice(): float
    {
        return $this->discounted_price ?? $this->price;
    }

    public function getProfessionalPrice(): float
    {
        return (float) ($this->professional_price ?? ((float) $this->price * 0.80));
    }
    public function attributes()
    {
        return $this->belongsToMany(
            AttributeValue::class,
            'variant_attribute_values',
            'product_variant_id',
            'attribute_value_id'
        );
    }

    public function variantAttributes()
    {
        return $this->hasMany(VariantAttributeValue::class, 'product_variant_id');
    }

}
