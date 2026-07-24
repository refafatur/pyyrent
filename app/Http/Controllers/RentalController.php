<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRentalRequest;
use App\Models\Rental;
use App\Services\RentalService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    protected RentalService $rentalService;

    public function __construct(RentalService $rentalService)
    {
        $this->rentalService = $rentalService;
    }

    // User view - only shows their own transactions
    public function index(Request $request)
    {
        $query = Rental::with('car.category');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $rentals = $query->latest()->get();

        return view('rentals.index', compact('rentals'));
    }

    // Admin view - shows all transactions with management capabilities
    public function adminIndex(Request $request)
    {
        $query = Rental::with('car.category');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_nik', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $rentals = $query->latest()->get();

        return view('admin.rentals.index', compact('rentals'));
    }

    public function store(StoreRentalRequest $request)
    {
        $rental = $this->rentalService->createRental($request->validated());

        return redirect()->route('rentals.invoice', $rental->id)
            ->with('success', 'Pemesanan berhasil dibuat! Silakan lakukan pembayaran dan konfirmasi.');
    }

    public function invoice(Rental $rental)
    {
        $rental->load('car.category');
        $waLink = $this->rentalService->generateWhatsAppLink($rental);

        return view('rentals.invoice', compact('rental', 'waLink'));
    }

    public function updateStatus(Request $request, Rental $rental)
    {
        $request->validate([
            'status' => 'required|in:Pending,Disetujui,Selesai,Dibatalkan',
        ]);

        $this->rentalService->updateRentalStatus($rental, $request->status);

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui!');
    }

    public function downloadPdf(Rental $rental)
    {
        $rental->load('car.category');

        $pdf = Pdf::loadView('rentals.pdf', compact('rental'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Invoice-' . $rental->invoice_number . '.pdf');
    }
}
