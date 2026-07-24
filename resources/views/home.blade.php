@extends('layouts.app')

@section('title', 'PyyRent - Beranda & Katalog Rental Mobil')

@section('content')
<!-- Hero Section -->
<section class="bg-white py-12 lg:py-20 opacity-0 animate-fadeIn">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            
            <div class="space-y-5">
                <div class="inline-block px-3 py-1 bg-blue-50 border border-blue-100 rounded-md">
                    <span class="text-xs font-medium text-blue-700">Rental Mobil Terpercaya</span>
                </div>
                
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 leading-tight">
                    Sewa Mobil untuk Perjalanan Anda
                </h1>
                
                <p class="text-base text-slate-600 leading-relaxed">
                    Kami menyediakan berbagai pilihan kendaraan dengan kondisi prima dan harga kompetitif. Booking mudah, pelayanan profesional.
                </p>

                <div class="flex flex-wrap gap-3 pt-3">
                    <a href="#catalog" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                        Lihat Katalog
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ route('rentals.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition">
                        Cek Pesanan
                    </a>
                </div>
            </div>

            <div class="hidden lg:block">
                <div class="relative w-full max-w-md mx-auto">
                    <img id="heroImage" 
                        src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=600&q=80" 
                        alt="Rental Mobil" 
                        class="rounded-lg shadow-lg w-full h-64 object-cover transition-opacity duration-700">
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-12 pt-10 border-t border-slate-200">
            <div class="text-center">
                <div class="text-3xl font-bold text-slate-900">{{ $stats['total_cars'] }}</div>
                <div class="text-sm text-slate-500 mt-1">Unit Tersedia</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600">{{ $stats['available_cars'] }}</div>
                <div class="text-sm text-slate-500 mt-1">Siap Disewa</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-orange-600">{{ $stats['rented_cars'] }}</div>
                <div class="text-sm text-slate-500 mt-1">Sedang Disewa</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600">24/7</div>
                <div class="text-sm text-slate-500 mt-1">Layanan</div>
            </div>
        </div>
    </div>
</section>

<!-- Catalog Section -->
<section id="catalog" class="bg-slate-50 py-16 opacity-0 animate-fadeIn animation-delay-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-900">Pilih Kendaraan</h2>
            <p class="text-slate-600 mt-1">Temukan mobil yang sesuai dengan kebutuhan Anda</p>
        </div>

        <!-- Filter -->
        <div class="bg-white p-5 rounded-lg shadow-sm border border-slate-200 mb-8">
            <form action="{{ route('home') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4">
                    
                    <div class="lg:col-span-5">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Cari Mobil</label>
                        <input type="text" name="search" 
                            class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                            placeholder="Nama mobil atau plat nomor..." 
                            value="{{ $search }}">
                    </div>

                    <div class="lg:col-span-3">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori</label>
                        <select name="category_id" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->cars_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Transmisi</label>
                        <select name="transmission" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua</option>
                            <option value="Manual" {{ $transmission == 'Manual' ? 'selected' : '' }}>Manual</option>
                            <option value="Automatic" {{ $transmission == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2 flex items-end gap-2">
                        <button type="submit" class="flex-1 py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-md transition">
                            Cari
                        </button>
                        <a href="{{ route('home') }}" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-md border border-slate-300 transition" title="Reset">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Car Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($cars as $car)
                <div class="bg-white rounded-lg overflow-hidden shadow-sm border border-slate-200 hover:shadow-md transition">
                    <div class="relative h-48 bg-slate-100">
                        <img src="{{ $car->image_asset }}" 
                            alt="{{ $car->name }}" 
                            class="w-full h-full object-cover">
                        
                        <!-- Status Badge -->
                        <div class="absolute top-3 right-3">
                            @if($car->status === 'Tersedia')
                                <span class="px-2.5 py-1 bg-green-500 text-white text-xs font-medium rounded-md">
                                    Tersedia
                                </span>
                            @elseif($car->status === 'Disewa')
                                <span class="px-2.5 py-1 bg-orange-500 text-white text-xs font-medium rounded-md">
                                    Disewa
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-slate-500 text-white text-xs font-medium rounded-md">
                                    Perawatan
                                </span>
                            @endif
                        </div>

                        <div class="absolute bottom-3 left-3">
                            <span class="px-2.5 py-1 bg-white/90 backdrop-blur text-slate-700 text-xs font-medium rounded-md">
                                {{ $car->category->name }}
                            </span>
                        </div>
                    </div>

                    <div class="p-5">
                        <div class="mb-3">
                            <div class="text-xs text-blue-600 font-medium mb-1">{{ $car->brand }}</div>
                            <h3 class="text-lg font-bold text-slate-900">{{ $car->name }}</h3>
                        </div>
                        
                        <!-- Specs -->
                        <div class="grid grid-cols-2 gap-2 mb-4 text-xs text-slate-600">
                            <div class="flex items-center gap-1.5">
                                <i class="bi bi-gear text-slate-400"></i> {{ $car->transmission }}
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="bi bi-fuel-pump text-slate-400"></i> {{ $car->fuel_type }}
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="bi bi-people text-slate-400"></i> {{ $car->seats }} Kursi
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="bi bi-card-text text-slate-400"></i> {{ $car->plat_nomor }}
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                            <div>
                                <div class="text-xs text-slate-500">Per Hari</div>
                                <div class="text-lg font-bold text-slate-900">{{ $car->formatted_price }}</div>
                            </div>
                            
                            @if($car->status === 'Tersedia')
                                <a href="{{ route('cars.show', $car->id) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-md transition">
                                    Sewa
                                </a>
                            @else
                                <a href="{{ route('cars.show', $car->id) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm rounded-md transition">
                                    Detail
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-lg border border-slate-200">
                    <i class="bi bi-car-front text-slate-300 text-5xl"></i>
                    <h3 class="text-lg font-medium text-slate-900 mt-4">Tidak Ada Mobil Ditemukan</h3>
                    <p class="text-slate-500 text-sm mt-1">Coba ubah filter pencarian Anda</p>
                    <a href="{{ route('home') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md">
                        Reset Filter
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Image slider for hero section
    const heroImages = [
        'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1583121274602-3e2820c69888?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1580273916550-e323be2ae537?auto=format&fit=crop&w=600&q=80'
    ];
    
    let currentImageIndex = 0;
    const heroImageElement = document.getElementById('heroImage');
    
    function changeHeroImage() {
        if (heroImageElement) {
            heroImageElement.style.opacity = '0';
            
            setTimeout(() => {
                currentImageIndex = (currentImageIndex + 1) % heroImages.length;
                heroImageElement.src = heroImages[currentImageIndex];
                heroImageElement.style.opacity = '1';
            }, 700);
        }
    }
    
    // Change image every 5 seconds
    setInterval(changeHeroImage, 5000);
</script>
@endpush
