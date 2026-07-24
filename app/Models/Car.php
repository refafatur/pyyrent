<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'brand',
        'plat_nomor',
        'transmission',
        'fuel_type',
        'seats',
        'price_per_day',
        'image_url',
        'status',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    // Helper OOP method for formatted price
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price_per_day, 0, ',', '.');
    }

    // Helper OOP method for dynamic local/URL image asset
    public function getImageAssetAttribute(): string
    {
        if (empty($this->image_url)) {
            return asset('images/cars/default.jpg');
        }

        if (Str::startsWith($this->image_url, ['http://', 'https://'])) {
            return $this->image_url;
        }

        return asset($this->image_url);
    }
}
