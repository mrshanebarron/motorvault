<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $guarded = [];

    protected $casts = [
        'features' => 'array',
        'gallery' => 'array',
        'is_featured' => 'boolean',
    ];

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price);
    }

    public function getFormattedMileageAttribute(): string
    {
        return number_format($this->mileage) . ' mi';
    }
}
