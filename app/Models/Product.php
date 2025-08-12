<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'quantity',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    public function properties()
    {
        return $this->hasMany(ProductProperty::class);
    }

    public function scopeFilterByProperties($query, $properties)
    {
        if (empty($properties)) {
            return $query;
        }

        foreach ($properties as $propertyName => $propertyValues) {
            if (is_array($propertyValues) && !empty($propertyValues)) {
                $query->whereHas('properties', function ($q) use ($propertyName, $propertyValues) {
                    $q->where('property_name', $propertyName)
                      ->whereIn('property_value', $propertyValues);
                });
            }
        }

        return $query;
    }
}
