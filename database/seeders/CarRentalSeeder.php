<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Category;
use App\Models\Rental;
use Illuminate\Database\Seeder;

class CarRentalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories
        $catMPV = Category::updateOrCreate(['slug' => 'mpv-family'], ['name' => 'MPV / Family', 'icon' => 'bi-people-fill']);
        $catSUV = Category::updateOrCreate(['slug' => 'suv-adventure'], ['name' => 'SUV / Adventure', 'icon' => 'bi-shield-shaded']);
        $catSedan = Category::updateOrCreate(['slug' => 'sedan-luxury'], ['name' => 'Sedan / Luxury', 'icon' => 'bi-gem']);
        $catEV = Category::updateOrCreate(['slug' => 'ev-electric'], ['name' => 'EV / Electric', 'icon' => 'bi-lightning-charge-fill']);

        // 2. Cars with Local Image Paths in public/images/cars/
        $car1 = Car::updateOrCreate(
            ['plat_nomor' => 'B 1234 RFA'],
            [
                'category_id' => $catMPV->id,
                'name' => 'Avanza Veloz 1.5 Q CVT',
                'brand' => 'Toyota',
                'transmission' => 'Automatic',
                'fuel_type' => 'Bensin',
                'seats' => 7,
                'price_per_day' => 450000,
                'image_url' => 'images/cars/avanza.jpg',
                'status' => 'Tersedia',
                'description' => 'Mobil keluarga paling populer, irit bahan bakar, kenyamanan ekstra dengan fitur TSS (Toyota Safety Sense).',
            ]
        );

        $car2 = Car::updateOrCreate(
            ['plat_nomor' => 'B 5678 SUV'],
            [
                'category_id' => $catSUV->id,
                'name' => 'Pajero Sport Dakar 4x2',
                'brand' => 'Mitsubishi',
                'transmission' => 'Automatic',
                'fuel_type' => 'Diesel',
                'seats' => 7,
                'price_per_day' => 850000,
                'image_url' => 'images/cars/pajero.jpg',
                'status' => 'Tersedia',
                'description' => 'SUV tangguh untuk segala medan, desain gagah, sunroof, dan mesin diesel bertenaga turbo.',
            ]
        );

        $car3 = Car::updateOrCreate(
            ['plat_nomor' => 'B 9999 SDN'],
            [
                'category_id' => $catSedan->id,
                'name' => 'Civic RS Turbo 1.5',
                'brand' => 'Honda',
                'transmission' => 'Automatic',
                'fuel_type' => 'Bensin',
                'seats' => 5,
                'price_per_day' => 950000,
                'image_url' => 'images/cars/civic.jpg',
                'status' => 'Tersedia',
                'description' => 'Sedan sporty nan elegan dengan performa mesin turbo, interior premium, dan kemudi yang sangat presisi.',
            ]
        );

        $car4 = Car::updateOrCreate(
            ['plat_nomor' => 'B 8888 EV'],
            [
                'category_id' => $catEV->id,
                'name' => 'Ioniq 5 Long Range',
                'brand' => 'Hyundai',
                'transmission' => 'Automatic',
                'fuel_type' => 'Listrik',
                'seats' => 5,
                'price_per_day' => 1200000,
                'image_url' => 'images/cars/ioniq.jpg',
                'status' => 'Tersedia',
                'description' => 'Mobil listrik futuristic ramah lingkungan, kabin sangat luas, fitur V2L, serta jarak tempuh hingga 481 KM.',
            ]
        );

        $car5 = Car::updateOrCreate(
            ['plat_nomor' => 'B 2468 ZNX'],
            [
                'category_id' => $catMPV->id,
                'name' => 'Innova Zenix Hybrid V',
                'brand' => 'Toyota',
                'transmission' => 'Automatic',
                'fuel_type' => 'Hybrid',
                'seats' => 7,
                'price_per_day' => 650000,
                'image_url' => 'images/cars/zenix.jpg',
                'status' => 'Disewa',
                'description' => 'Generasi MPV legendaris bermesin hybrid super senyap, panoramic sunroof, dan suspensi TNGA yang empuk.',
            ]
        );

        // 3. Sample Rental
        Rental::updateOrCreate(
            ['invoice_number' => 'INV-20260724-DEMO1'],
            [
                'car_id' => $car5->id,
                'customer_name' => 'Ahmad Fatur',
                'customer_nik' => '3271012304950001',
                'customer_phone' => '081298765432',
                'customer_email' => 'ahmad.fatur@example.com',
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays(3)->toDateString(),
                'total_days' => 3,
                'total_price' => 1950000,
                'payment_method' => 'Transfer Bank (BCA)',
                'status' => 'Disetujui',
                'notes' => 'Perjalanan dinas ke Bandung. Diantar ke lokasi.',
            ]
        );
    }
}
