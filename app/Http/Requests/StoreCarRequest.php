<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $carId = $this->car ? $this->car->id : null;

        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'plat_nomor' => 'required|string|max:20|unique:cars,plat_nomor,' . $carId,
            'transmission' => 'required|in:Manual,Automatic',
            'fuel_type' => 'required|in:Bensin,Diesel,Listrik,Hybrid',
            'seats' => 'required|integer|min:1|max:50',
            'price_per_day' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'image_url' => 'nullable|string|max:1000',
            'status' => 'required|in:Tersedia,Disewa,Perawatan',
            'description' => 'nullable|string',
        ];
    }
}
