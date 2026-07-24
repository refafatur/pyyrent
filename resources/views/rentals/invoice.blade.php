@extends('layouts.app')

@section('title', 'Invoice ' . $rental->invoice_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('rentals.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-500 hover:text-blue-600 transition mb-2">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Transaksi
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900">Bukti Pemesanan / Invoice</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ $waLink }}" target="_blank" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-600/20 transition flex items-center gap-2">
                <i class="bi bi-whatsapp"></i> Konfirmasi WhatsApp
            </a>
            <a href="{{ route('rentals.pdf', $rental->id) }}" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-md shadow-rose-600/20 transition flex items-center gap-2">
                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
            </a>
            <button onclick="window.print()" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl transition flex items-center gap-2">
                <i class="bi bi-printer"></i> Cetak
            </button>
        </div>
    </div>

    <!-- Invoice Card Container -->
    <div class="bg-white rounded-3xl p-8 sm:p-12 shadow-xl shadow-slate-200/50 border border-slate-100" id="printableArea">
        
        <!-- Invoice Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start gap-6 mb-8 pb-8 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white text-sm">
                        <i class="bi bi-car-front-fill"></i>
                    </div>
                    <span class="text-2xl font-extrabold text-slate-900 tracking-tight">PyyRent</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Jalan Raya Utama No. 88, Jakarta Selatan<br>
                    Telp: (021) 8899-7766 | Email: info@pyyrent.id
                </p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block">INVOICE OFFICIAL</span>
                <span class="text-2xl font-extrabold text-slate-900 block mt-0.5">{{ $rental->invoice_number }}</span>
                <span class="inline-block mt-2 px-3 py-1 bg-slate-100 text-slate-600 text-xs font-medium rounded-full">
                    Tanggal: {{ $rental->created_at->format('d F Y') }}
                </span>
            </div>
        </div>

        <!-- Car Image & Details -->
        <div class="flex flex-col sm:flex-row gap-6 mb-8 p-5 bg-slate-50 rounded-2xl border border-slate-100">
            <div class="flex-shrink-0">
                <img src="{{ $rental->car->image_asset }}" alt="{{ $rental->car->name }}"
                    class="w-full sm:w-48 h-32 object-cover rounded-xl bg-slate-200">
            </div>
            <div class="flex-1">
                <div class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-1">{{ $rental->car->brand }}</div>
                <h3 class="text-xl font-extrabold text-slate-900">{{ $rental->car->name }}</h3>
                <p class="text-xs text-slate-500 mt-1 mb-3">
                    Plat Nomor: <span class="bg-slate-900 text-white px-1.5 py-0.5 rounded text-[10px] font-bold">{{ $rental->car->plat_nomor }}</span> &nbsp;|&nbsp;
                    Transmisi: {{ $rental->car->transmission }} &nbsp;|&nbsp;
                    BBM: {{ $rental->car->fuel_type }} &nbsp;|&nbsp;
                    {{ $rental->car->seats }} Kursi
                </p>
                <div class="flex gap-3 text-xs">
                    <div class="bg-white px-3 py-2 rounded-xl border border-slate-200">
                        <span class="text-slate-400 block">Mulai Sewa</span>
                        <strong class="text-slate-800">{{ $rental->start_date->format('d/m/Y') }}</strong>
                    </div>
                    <div class="flex items-center text-slate-400 text-lg">→</div>
                    <div class="bg-white px-3 py-2 rounded-xl border border-slate-200">
                        <span class="text-slate-400 block">Selesai Sewa</span>
                        <strong class="text-slate-800">{{ $rental->end_date->format('d/m/Y') }}</strong>
                    </div>
                    <div class="bg-blue-50 px-3 py-2 rounded-xl border border-blue-100">
                        <span class="text-blue-400 block">Durasi</span>
                        <strong class="text-blue-700">{{ $rental->total_days }} Hari</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Detail Pelanggan</h4>
                <strong class="text-base text-slate-900 block">{{ $rental->customer_name }}</strong>
                <div class="text-xs text-slate-600 space-y-1 mt-2">
                    <div><strong>NIK:</strong> {{ $rental->customer_nik }}</div>
                    <div><strong>No. HP:</strong> {{ $rental->customer_phone }}</div>
                    <div><strong>Email:</strong> {{ $rental->customer_email }}</div>
                </div>
            </div>

            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Status & Pembayaran</h4>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs text-slate-500">Status Pesanan:</span>
                    @if($rental->status === 'Pending')
                        <span class="px-2.5 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-full border border-amber-200">Pending</span>
                    @elseif($rental->status === 'Disetujui')
                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-full border border-emerald-200">Disetujui / Lunas</span>
                    @elseif($rental->status === 'Selesai')
                        <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-full border border-blue-200">Selesai</span>
                    @else
                        <span class="px-2.5 py-1 bg-rose-50 text-rose-700 text-xs font-bold rounded-full border border-rose-200">Dibatalkan</span>
                    @endif
                </div>
                <div class="text-xs text-slate-600 space-y-1">
                    <div><strong>Metode:</strong> {{ $rental->payment_method }}</div>
                    <div><strong>Rekening:</strong> BCA 123-456-7890 a.n PyyRent</div>
                </div>
            </div>
        </div>

        <!-- Price Summary -->
        <div class="overflow-x-auto mb-8">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-900 text-white uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="py-3 px-4 rounded-l-xl">Deskripsi</th>
                        <th class="py-3 px-4 text-center">Durasi</th>
                        <th class="py-3 px-4 text-right">Harga / Hari</th>
                        <th class="py-3 px-4 text-right rounded-r-xl">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-4 px-4">
                            <strong class="text-slate-900">Sewa {{ $rental->car->brand }} {{ $rental->car->name }}</strong>
                            <div class="text-xs text-slate-500 mt-0.5">
                                {{ $rental->start_date->format('d/m/Y') }} s/d {{ $rental->end_date->format('d/m/Y') }}
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center font-bold text-slate-800">{{ $rental->total_days }} Hari</td>
                        <td class="py-4 px-4 text-right text-slate-700">{{ $rental->car->formatted_price }}</td>
                        <td class="py-4 px-4 text-right font-bold text-slate-900">{{ $rental->formatted_total_price }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-900">
                        <td colspan="3" class="py-4 px-4 text-right font-extrabold text-slate-900 text-base">TOTAL BIAYA:</td>
                        <td class="py-4 px-4 text-right font-extrabold text-blue-600 text-xl">{{ $rental->formatted_total_price }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($rental->notes)
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 mb-8">
                <span class="text-xs font-bold text-slate-700 block mb-1">Catatan Tambahan:</span>
                <p class="text-xs text-slate-600">{{ $rental->notes }}</p>
            </div>
        @endif

        <!-- Footer Info -->
        <div class="flex flex-col sm:flex-row justify-between items-center pt-6 border-t border-slate-100 gap-4">
            <p class="text-xs text-slate-400 max-w-sm">
                * Harap tunjukkan bukti invoice ini beserta dokumen KTP asli saat serah terima kendaraan di lokasi PyyRent.
            </p>
            <div class="p-3 bg-slate-50 border border-slate-200 rounded-2xl text-center">
                <i class="bi bi-qr-code text-3xl text-slate-800 block"></i>
                <span class="text-[10px] text-slate-400 block font-medium mt-0.5">Verifikasi Invoice</span>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        #printableArea, #printableArea * { visibility: visible; }
        #printableArea {
            position: absolute; left: 0; top: 0; width: 100%;
            border: none !important; box-shadow: none !important;
        }
    }
</style>
@endsection
