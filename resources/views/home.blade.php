@extends('layouts.app')

@section('title', 'PyyRent - Beranda & Katalog Rental Mobil')

@section('content')
<!-- 3D Scroll Hero Container - Must be outside for proper sticky -->
<div style="height: 500vh; margin: 0; padding: 0;">
    <!-- Hero Section yang STUCK -->
    <section class="sticky top-0 h-screen bg-slate-900 overflow-hidden flex items-center justify-center" style="margin: 0;">
        <!-- Canvas untuk 3D Scroll -->
        <canvas id="hero3d" class="absolute inset-0 w-full h-full"></canvas>
        
        <!-- Overlay gradient untuk text readability -->
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/40 via-transparent to-slate-900/60 pointer-events-none"></div>
        
        <!-- Initial Welcome Text - Shows at start (CENTER) -->
        <div class="relative z-10 text-center text-white px-4 opacity-0 transition-opacity duration-1000" id="welcomeText">
            <div class="max-w-4xl mx-auto space-y-6">
                <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/10 backdrop-blur-md border border-white/30 rounded-full">
                    <i class="bi bi-star-fill text-yellow-400 text-sm"></i>
                    <span class="text-sm font-medium">Premium Car Rental Experience</span>
                </div>
                
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold leading-tight drop-shadow-2xl">
                    Berkendara dengan<br><span class="text-blue-400">Gaya & Kenyamanan</span>
                </h1>
                
                <p class="text-xl text-slate-200 leading-relaxed max-w-2xl mx-auto drop-shadow-lg font-light">
                    Pilihan kendaraan premium untuk setiap momen perjalanan Anda
                </p>
            </div>
        </div>
        
        <!-- Main Content - Shows in middle (LEFT) -->
        <div class="absolute left-0 top-1/2 -translate-y-1/2 z-10 text-left text-white px-4 sm:px-8 lg:px-16 opacity-0 transition-opacity duration-700" id="heroContent">
            <div class="max-w-2xl space-y-5">
                <div class="inline-block px-4 py-2 bg-white/10 backdrop-blur-md border border-white/20 rounded-lg">
                    <span class="text-sm font-medium">Rental Mobil Premium</span>
                </div>
                
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight drop-shadow-lg">
                    Sewa Mobil untuk<br>Perjalanan Istimewa<br>Anda
                </h2>
                
                <p class="text-lg text-slate-200 leading-relaxed drop-shadow max-w-xl">
                    Armada terlengkap, kondisi prima, harga terjangkau. Booking mudah, pelayanan profesional 24/7
                </p>

                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="#catalog" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-slate-900 font-semibold rounded-lg hover:bg-slate-100 transition shadow-xl">
                        <i class="bi bi-car-front-fill"></i>
                        Lihat Katalog Mobil
                    </a>
                    <a href="{{ route('rentals.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-md text-white font-semibold rounded-lg border border-white/20 hover:bg-white/20 transition">
                        <i class="bi bi-receipt"></i>
                        Semua Transaksi
                    </a>
                </div>
            </div>
        </div>

        <!-- End Text - Shows at end (RIGHT) -->
        <div class="absolute right-0 top-1/2 -translate-y-1/2 z-10 text-right text-white px-4 sm:px-8 lg:px-16 opacity-0 transition-opacity duration-1000" id="endText">
            <div class="max-w-2xl ml-auto space-y-6">
                <h2 class="text-5xl sm:text-6xl lg:text-7xl font-bold leading-tight drop-shadow-2xl">
                    Siap<br>Melaju?
                </h2>
                
                <p class="text-xl text-slate-200 leading-relaxed drop-shadow-lg font-light">
                    Lihat koleksi lengkap<br>mobil kami di bawah
                </p>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="#catalog" class="inline-flex items-center gap-2 px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition shadow-2xl text-lg">
                        Jelajahi Sekarang
                        <i class="bi bi-arrow-down"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 text-white opacity-0 transition-opacity duration-500" id="scrollIndicator">
            <div class="flex flex-col items-center gap-2 animate-bounce">
                <span class="text-sm drop-shadow font-medium">Scroll untuk melihat</span>
                <i class="bi bi-chevron-down text-2xl"></i>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-white/10">
            <div id="progressBar" class="h-full bg-gradient-to-r from-blue-500 to-blue-400 transition-all duration-100 shadow-lg shadow-blue-500/50" style="width: 0%"></div>
        </div>
    </section>
</div>

<!-- Info Section -->
<section class="bg-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center p-6 bg-slate-50 rounded-lg">
                <div class="text-3xl font-bold text-slate-900">{{ $stats['total_cars'] }}</div>
                <div class="text-sm text-slate-500 mt-1">Unit Tersedia</div>
            </div>
            <div class="text-center p-6 bg-slate-50 rounded-lg">
                <div class="text-3xl font-bold text-green-600">{{ $stats['available_cars'] }}</div>
                <div class="text-sm text-slate-500 mt-1">Siap Disewa</div>
            </div>
            <div class="text-center p-6 bg-slate-50 rounded-lg">
                <div class="text-3xl font-bold text-orange-600">{{ $stats['rented_cars'] }}</div>
                <div class="text-sm text-slate-500 mt-1">Sedang Disewa</div>
            </div>
            <div class="text-center p-6 bg-slate-50 rounded-lg">
                <div class="text-3xl font-bold text-blue-600">24/7</div>
                <div class="text-sm text-slate-500 mt-1">Layanan</div>
            </div>
        </div>
    </div>
</section>

<!-- Catalog Section -->
<section id="catalog" class="bg-slate-50 py-16">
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
    // 3D Scroll Animation with Frame-by-Frame
    const canvas = document.getElementById('hero3d');
    const context = canvas.getContext('2d');
    const welcomeText = document.getElementById('welcomeText');
    const heroContent = document.getElementById('heroContent');
    const endText = document.getElementById('endText');
    const scrollIndicator = document.getElementById('scrollIndicator');
    const progressBar = document.getElementById('progressBar');

    const frameCount = 40;
    const currentFrame = index => (
        `/images/header/ezgif-frame-${(index + 1).toString().padStart(3, '0')}.jpg`
    );

    // Set canvas size
    function setCanvasSize() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    setCanvasSize();
    window.addEventListener('resize', setCanvasSize);

    // Preload images
    const images = [];
    let imagesLoaded = 0;

    for (let i = 0; i < frameCount; i++) {
        const img = new Image();
        img.src = currentFrame(i);
        img.onload = () => {
            imagesLoaded++;
            if (imagesLoaded === 1) {
                // Show first frame immediately
                updateImage(0);
                // Show welcome text after first frame
                setTimeout(() => {
                    welcomeText.style.opacity = '1';
                }, 300);
            }
            if (imagesLoaded === frameCount) {
                // All images loaded, show scroll indicator
                setTimeout(() => {
                    scrollIndicator.style.opacity = '1';
                }, 500);
            }
        };
        images.push(img);
    }

    // Update image based on scroll
    function updateImage(index) {
        if (images[index] && images[index].complete) {
            // Calculate scaling to cover canvas while maintaining aspect ratio
            const hRatio = canvas.width / images[index].width;
            const vRatio = canvas.height / images[index].height;
            const ratio = Math.max(hRatio, vRatio);
            const centerShift_x = (canvas.width - images[index].width * ratio) / 2;
            const centerShift_y = (canvas.height - images[index].height * ratio) / 2;
            
            context.clearRect(0, 0, canvas.width, canvas.height);
            context.drawImage(
                images[index],
                0, 0, images[index].width, images[index].height,
                centerShift_x, centerShift_y, images[index].width * ratio, images[index].height * ratio
            );
        }
    }

    // Get hero container element
    const heroContainer = document.querySelector('div[style*="500vh"]');
    const heroContainerHeight = heroContainer.offsetHeight;

    // Scroll animation
    window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset;
        
        // Calculate progress within hero container (0 to 1)
        const heroProgress = Math.min(scrollTop / (heroContainerHeight - window.innerHeight), 1);
        
        // Update progress bar
        progressBar.style.width = (heroProgress * 100) + '%';
        
        // Calculate frame index (only changes within hero section)
        const frameIndex = Math.min(
            frameCount - 1,
            Math.floor(heroProgress * frameCount)
        );

        requestAnimationFrame(() => updateImage(frameIndex));

        // Text transitions based on progress
        // Welcome text: 0% - 20%
        if (heroProgress < 0.20) {
            const opacity = Math.max(0, 1 - (heroProgress / 0.20));
            welcomeText.style.opacity = opacity;
        } else {
            welcomeText.style.opacity = 0;
        }

        // Main content: 35% - 65%
        if (heroProgress >= 0.30 && heroProgress <= 0.70) {
            let opacity;
            if (heroProgress < 0.40) {
                // Fade in 30% to 40%
                opacity = (heroProgress - 0.30) / 0.10;
            } else if (heroProgress > 0.60) {
                // Fade out 60% to 70%
                opacity = 1 - ((heroProgress - 0.60) / 0.10);
            } else {
                opacity = 1;
            }
            heroContent.style.opacity = Math.max(0, Math.min(1, opacity));
        } else {
            heroContent.style.opacity = 0;
        }

        // End text: 80% - 100%
        if (heroProgress >= 0.75) {
            const opacity = (heroProgress - 0.75) / 0.25;
            endText.style.opacity = Math.max(0, Math.min(1, opacity));
        } else {
            endText.style.opacity = 0;
        }

        // Hide scroll indicator when scrolling starts
        if (scrollTop > 100) {
            scrollIndicator.style.opacity = '0';
        } else if (imagesLoaded === frameCount && heroProgress < 0.05) {
            scrollIndicator.style.opacity = '1';
        }
    });

    // Initial render
    updateImage(0);
    
    // Show welcome text on load
    if (window.pageYOffset === 0) {
        setTimeout(() => {
            welcomeText.style.opacity = '1';
        }, 300);
    }
</script>
@endpush
