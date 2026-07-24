<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class CarService
{
    /**
     * Get filtered list of cars
     */
    public function getFilteredCars(?string $search = null, ?int $categoryId = null, ?string $transmission = null): Collection
    {
        $query = Car::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('plat_nomor', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($transmission) {
            $query->where('transmission', $transmission);
        }

        return $query->latest()->get();
    }

    /**
     * Store new car with optional local image upload
     */
    public function createCar(array $data, ?UploadedFile $imageFile = null): Car
    {
        // Remove the 'image' key (UploadedFile) before DB insert
        unset($data['image']);

        if ($imageFile) {
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('images/cars'), $filename);
            $data['image_url'] = 'images/cars/' . $filename;
        }

        return Car::create($data);
    }

    /**
     * Update existing car with optional local image upload
     */
    public function updateCar(Car $car, array $data, ?UploadedFile $imageFile = null): bool
    {
        // Remove the 'image' key (UploadedFile) before DB update
        unset($data['image']);

        if ($imageFile) {
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('images/cars'), $filename);
            $data['image_url'] = 'images/cars/' . $filename;
        }

        return $car->update($data);
    }

    /**
     * Delete car
     */
    public function deleteCar(Car $car): ?bool
    {
        return $car->delete();
    }

    /**
     * Get dashboard summary stats
     */
    public function getStats(): array
    {
        return [
            'total_cars' => Car::count(),
            'available_cars' => Car::where('status', 'Tersedia')->count(),
            'rented_cars' => Car::where('status', 'Disewa')->count(),
            'total_categories' => Category::count(),
        ];
    }
}
