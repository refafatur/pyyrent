@extends('layouts.admin')

@section('title', 'Kelola Transaksi Penyewaan - Admin PyyRent')

@section('page-title', 'Kelola Transaksi Penyewaan')
@section('page-subtitle', 'Manajemen dan pemantauan seluruh transaksi pemesanan rental mobil')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="bi bi-speedometer2 text-blue-600"></i> Kelola Transaksi Penyewaan
            </h1>
            <p class="text-sm text-slate-500 mt-1">Manajemen dan pemantauan seluruh transaksi pemesanan rental mobil</p>
        </div>
    </div>

    <!-- Filter Card Tailwind -->
    <div class="bg-white p-6 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100">
        <form action="{{ route('admin.rentals.index') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-6">
                    <input type="text" name="search" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Cari No. Invoice, Nama Pemesan, NIK, No. Telp..." value="{{ request('search') }}">
                </div>
                <div class="md:col-span-4">
                    <select name="status" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition shadow-md shadow-blue-500/20">Filter</button>
                    <a href="{{ route('admin.rentals.index') }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl border border-slate-200 transition" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 uppercase text-xs font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-4 px-6">No. Invoice</th>
                        <th class="py-4 px-6">Pelanggan</th>
                        <th class="py-4 px-6">NIK</th>
                        <th class="py-4 px-6">Armada Mobil</th>
                        <th class="py-4 px-6">Tanggal Sewa</th>
                        <th class="py-4 px-6">Total Biaya</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rentals as $rental)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <a href="{{ route('rentals.invoice', $rental->id) }}" class="font-bold text-blue-600 hover:underline">
                                    {{ $rental->invoice_number }}
                                </a>
                                <span class="block text-xs text-slate-400 mt-0.5">{{ $rental->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <strong class="text-slate-900 font-bold block">{{ $rental->customer_name }}</strong>
                                <span class="text-xs text-slate-500"><i class="bi bi-whatsapp text-emerald-500"></i> {{ $rental->customer_phone }}</span>
                                @if($rental->customer_email)
                                    <span class="block text-xs text-slate-500"><i class="bi bi-envelope"></i> {{ $rental->customer_email }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-xs font-mono text-slate-700">{{ $rental->customer_nik }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $rental->car->image_asset }}" class="w-10 h-8 rounded-lg object-cover bg-slate-100">
                                    <div>
                                        <strong class="text-xs font-bold text-slate-900 block">{{ $rental->car->brand }} {{ $rental->car->name }}</strong>
                                        <span class="px-1.5 py-0.5 bg-slate-900 text-white text-[10px] rounded">{{ $rental->car->plat_nomor }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-xs">
                                <span class="font-semibold text-slate-800 block">{{ $rental->start_date->format('d/m/Y') }} - {{ $rental->end_date->format('d/m/Y') }}</span>
                                <span class="text-slate-400">({{ $rental->total_days }} Hari)</span>
                            </td>
                            <td class="py-4 px-6 font-bold text-blue-600">
                                {{ $rental->formatted_total_price }}
                            </td>
                            <td class="py-4 px-6">
                                @if($rental->status === 'Pending')
                                    <span class="px-2.5 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-full border border-amber-200">Pending</span>
                                @elseif($rental->status === 'Disetujui')
                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-full border border-emerald-200">Disetujui</span>
                                @elseif($rental->status === 'Selesai')
                                    <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-full border border-blue-200">Selesai</span>
                                @else
                                    <span class="px-2.5 py-1 bg-rose-50 text-rose-700 text-xs font-bold rounded-full border border-rose-200">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('rentals.invoice', $rental->id) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl border border-slate-200 transition" title="Lihat Invoice">
                                        Invoice
                                    </a>

                                    <a href="{{ route('rentals.pdf', $rental->id) }}" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold rounded-xl border border-rose-200 transition" title="Unduh PDF">
                                        PDF
                                    </a>

                                    <!-- Admin Status Change Menu -->
                                    <div x-data="{ open: false }" class="relative inline-block text-left">
                                        <button @click="open = !open" class="px-2.5 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 text-xs font-semibold rounded-xl border border-blue-200">
                                            Status <i class="bi bi-chevron-down text-[10px]"></i>
                                        </button>

                                        <div x-show="open" @click.outside="open = false" x-transition class="origin-top-right absolute right-0 mt-2 w-36 rounded-2xl shadow-xl bg-white border border-slate-100 z-20 py-1 text-xs">
                                            <form action="{{ route('admin.rentals.update-status', $rental->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Pending">
                                                <button type="submit" class="w-full text-left px-3 py-2 text-amber-600 hover:bg-slate-50 font-medium">Pending</button>
                                            </form>
                                            <form action="{{ route('admin.rentals.update-status', $rental->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Disetujui">
                                                <button type="submit" class="w-full text-left px-3 py-2 text-emerald-600 hover:bg-slate-50 font-medium">Disetujui</button>
                                            </form>
                                            <form action="{{ route('admin.rentals.update-status', $rental->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Selesai">
                                                <button type="submit" class="w-full text-left px-3 py-2 text-blue-600 hover:bg-slate-50 font-medium">Selesai</button>
                                            </form>
                                            <form action="{{ route('admin.rentals.update-status', $rental->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Dibatalkan">
                                                <button type="submit" class="w-full text-left px-3 py-2 text-rose-600 hover:bg-slate-50 font-medium">Dibatalkan</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">Belum ada transaksi pemesanan sewa mobil.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
