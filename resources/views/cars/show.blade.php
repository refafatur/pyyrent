@extends('layouts.app')

@section('title', $car->name . ' - Detail & Pemesanan Mobil')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-500 hover:text-blue-600 transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Katalog Mobil
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Car Specs & Details -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-3xl overflow-hidden shadow-xl shadow-slate-200/50 border border-slate-100 p-6">
                <div class="relative h-80 rounded-2xl overflow-hidden mb-6 bg-slate-100">
                    <img src="{{ $car->image_asset }}" 
                        alt="{{ $car->name }}" class="w-full h-full object-cover">
                </div>

                <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100">
                            <i class="bi {{ $car->category->icon ?? 'bi-car-front' }}"></i> {{ $car->category->name }}
                        </span>
                        <h1 class="text-3xl font-extrabold text-slate-900 mt-2">{{ $car->name }}</h1>
                        <p class="text-sm text-slate-500 mt-1">Brand: <strong>{{ $car->brand }}</strong> | Plat Nomor: <strong class="bg-slate-900 text-white px-2 py-0.5 rounded text-xs">{{ $car->plat_nomor }}</strong></p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 block">Harga Sewa / Hari</span>
                        <span class="text-2xl font-extrabold text-blue-600">{{ $car->formatted_price }}</span>
                    </div>
                </div>

                <hr class="border-slate-100 my-6">

                <!-- Specs Grid -->
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="bi bi-sliders text-blue-600"></i> Spesifikasi Utama Armada
                </h3>
                
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                    <div class="p-3.5 bg-slate-50 rounded-2xl text-center border border-slate-100">
                        <i class="bi bi-gear-wide-connected text-blue-500 text-2xl mb-1 block"></i>
                        <span class="text-[11px] text-slate-400 block">Transmisi</span>
                        <strong class="text-xs text-slate-800">{{ $car->transmission }}</strong>
                    </div>
                    <div class="p-3.5 bg-slate-50 rounded-2xl text-center border border-slate-100">
                        <i class="bi bi-fuel-pump text-rose-500 text-2xl mb-1 block"></i>
                        <span class="text-[11px] text-slate-400 block">Bahan Bakar</span>
                        <strong class="text-xs text-slate-800">{{ $car->fuel_type }}</strong>
                    </div>
                    <div class="p-3.5 bg-slate-50 rounded-2xl text-center border border-slate-100">
                        <i class="bi bi-people text-indigo-500 text-2xl mb-1 block"></i>
                        <span class="text-[11px] text-slate-400 block">Kapasitas</span>
                        <strong class="text-xs text-slate-800">{{ $car->seats }} Kursi</strong>
                    </div>
                    <div class="p-3.5 bg-slate-50 rounded-2xl text-center border border-slate-100">
                        <i class="bi bi-shield-check text-emerald-500 text-2xl mb-1 block"></i>
                        <span class="text-[11px] text-slate-400 block">Status Unit</span>
                        <strong class="text-xs {{ $car->status === 'Tersedia' ? 'text-emerald-600' : 'text-amber-600' }}">{{ $car->status }}</strong>
                    </div>
                </div>

                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-2 flex items-center gap-2">
                    <i class="bi bi-info-circle text-blue-600"></i> Deskripsi Layanan
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $car->description ?: 'Armada dirawat secara berkala di bengkel resmi, dijamin bersih, harum, dan siap tempuh perjalanan luar kota maupun dalam kota.' }}
                </p>
            </div>
        </div>

        <!-- Right Column: Booking Form -->
        <div class="lg:col-span-5 lg:sticky lg:top-28">
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/60 border border-slate-100">
                <h3 class="text-xl font-extrabold text-slate-900 mb-1 flex items-center gap-2">
                    <i class="bi bi-journal-text text-blue-600"></i> Formulir Pemesanan
                </h3>
                <p class="text-xs text-slate-500 mb-6">Lengkapi formulir di bawah ini untuk memesan kendaraan</p>

                @if($car->status !== 'Tersedia')
                    <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-2xl flex items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill text-amber-600"></i>
                        <span>Mobil ini saat ini sedang <strong>{{ $car->status }}</strong>. Pemesanan belum tersedia.</span>
                    </div>
                @else
                    <form action="{{ route('rentals.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="car_id" value="{{ $car->id }}">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap (Sesuai KTP)</label>
                            <input type="text" name="customer_name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ahmad Fatur" value="{{ old('customer_name') }}">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIK (16 Digit)</label>
                                <input type="text" name="customer_nik" required maxlength="16" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="3271..." value="{{ old('customer_nik') }}">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. WhatsApp/HP</label>
                                <input type="text" name="customer_phone" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="08123456..." value="{{ old('customer_phone') }}">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Email</label>
                            <input type="email" name="customer_email" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="nama@email.com" value="{{ old('customer_email') }}">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tgl Mulai Sewa</label>
                                <input type="date" name="start_date" id="start_date" required min="{{ date('Y-m-d') }}" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('start_date', date('Y-m-d')) }}">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tgl Selesai Sewa</label>
                                <input type="date" name="end_date" id="end_date" required min="{{ date('Y-m-d') }}" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('end_date', date('Y-m-d', strtotime('+1 day'))) }}">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Metode Pembayaran</label>
                            <select name="payment_method" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="Transfer Bank (BCA)">Transfer Bank (BCA)</option>
                                <option value="Transfer Bank (Mandiri)">Transfer Bank (Mandiri)</option>
                                <option value="E-Wallet (GoPay/OVO)">E-Wallet (GoPay/OVO)</option>
                                <option value="Tunai / Cash di Lokasi">Tunai / Cash di Lokasi</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan (Opsional)</label>
                            <textarea name="notes" rows="2" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Informasi lokasi penjemputan...">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Live Calc Box Tailwind -->
                        <div class="p-4 bg-blue-50/70 border border-blue-100 rounded-2xl space-y-2">
                            <div class="flex justify-between text-xs text-slate-600">
                                <span>Durasi Sewa:</span>
                                <strong id="calcDays" class="text-slate-900">1 Hari</strong>
                            </div>
                            <div class="flex justify-between text-xs text-slate-600">
                                <span>Harga / Hari:</span>
                                <strong class="text-slate-900">{{ $car->formatted_price }}</strong>
                            </div>
                            <div class="pt-2 border-t border-blue-200/60 flex justify-between items-center">
                                <span class="font-bold text-slate-800 text-sm">Total Biaya:</span>
                                <span class="text-xl font-extrabold text-blue-600" id="calcTotal">{{ $car->formatted_price }}</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-500/25 transition">
                            <i class="bi bi-check-circle me-1"></i> Konfirmasi Booking Mobil
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pricePerDay = {{ $car->price_per_day }};
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const calcDays = document.getElementById('calcDays');
        const calcTotal = document.getElementById('calcTotal');

        function calculateCost() {
            if (!startDateInput || !endDateInput) return;
            const start = new Date(startDateInput.value);
            const end = new Date(endDateInput.value);

            if (start && end && end >= start) {
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) || 1;
                const total = diffDays * pricePerDay;

                calcDays.innerText = diffDays + ' Hari';
                calcTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
            } else {
                calcDays.innerText = '1 Hari';
                calcTotal.innerText = 'Rp ' + pricePerDay.toLocaleString('id-ID');
            }
        }

        if (startDateInput && endDateInput) {
            startDateInput.addEventListener('change', calculateCost);
            endDateInput.addEventListener('change', calculateCost);
            calculateCost();
        }
    });
</script>
@endpush
