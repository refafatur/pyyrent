<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Support\Str;

class RentalService
{
    /**
     * Process new rental booking
     */
    public function createRental(array $data): Rental
    {
        $car = Car::findOrFail($data['car_id']);

        $startDate = Carbon::parse($data['start_date']);
        $endDate = Carbon::parse($data['end_date']);
        
        $totalDays = max(1, $startDate->diffInDays($endDate));
        $totalPrice = $totalDays * $car->price_per_day;

        $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        $rental = Rental::create([
            'invoice_number' => $invoiceNumber,
            'car_id' => $car->id,
            'customer_name' => $data['customer_name'],
            'customer_nik' => $data['customer_nik'],
            'customer_phone' => $data['customer_phone'],
            'customer_email' => $data['customer_email'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'total_days' => $totalDays,
            'total_price' => $totalPrice,
            'payment_method' => $data['payment_method'] ?? 'Transfer Bank',
            'status' => 'Pending',
            'notes' => $data['notes'] ?? null,
        ]);

        // Update car status to Disewa if approved or pending based on app workflow
        // Here we keep car available or set to disewa once approved
        return $rental;
    }

    /**
     * Update status rental & sync car status
     */
    public function updateRentalStatus(Rental $rental, string $status): bool
    {
        $rental->update(['status' => $status]);

        if ($status === 'Disetujui') {
            $rental->car->update(['status' => 'Disewa']);
        } elseif (in_array($status, ['Selesai', 'Dibatalkan'])) {
            $rental->car->update(['status' => 'Tersedia']);
        }

        return true;
    }

    /**
     * Build WhatsApp URL for notification confirmation
     */
    public function generateWhatsAppLink(Rental $rental): string
    {
        $adminPhone = '6281234567890'; // Default store phone number
        $message = "Halo Admin Rental Mobil, saya ingin konfirmasi pesanan sewa mobil:\n\n"
            . "📌 *No Invoice:* {$rental->invoice_number}\n"
            . "🚗 *Mobil:* {$rental->car->brand} {$rental->car->name} ({$rental->car->plat_nomor})\n"
            . "👤 *Nama:* {$rental->customer_name}\n"
            . "📅 *Tgl Sewa:* {$rental->start_date->format('d/m/Y')} s/d {$rental->end_date->format('d/m/Y')} ({$rental->total_days} Hari)\n"
            . "💰 *Total Biaya:* {$rental->formatted_total_price}\n"
            . "💳 *Metode:* {$rental->payment_method}\n\n"
            . "Mohon konfirmasi pesanan saya. Terima kasih!";

        return 'https://wa.me/' . $adminPhone . '?text=' . urlencode($message);
    }
}
