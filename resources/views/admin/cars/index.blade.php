@extends('layouts.admin')

@section('title', 'Kelola Armada Mobil - Admin PyyRent')

@section('page-title', 'Kelola Armada Mobil')
@section('page-subtitle', 'Manajemen unit mobil, harga sewa, status ketersediaan, dan upload foto lokal')

@section('content')
<div class="space-y-6" x-data="{ showAddModal: false, editModalCar: null }">
    
    <!-- Stats Grid & Add Button -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 flex-1">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 border-l-4 border-l-blue-600">
            <span class="text-xs text-slate-400 font-medium block">Total Armada</span>
            <span class="text-3xl font-extrabold text-slate-900 mt-1 block">{{ $stats['total_cars'] }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 border-l-4 border-l-emerald-500">
            <span class="text-xs text-slate-400 font-medium block">Mobil Tersedia</span>
            <span class="text-3xl font-extrabold text-emerald-600 mt-1 block">{{ $stats['available_cars'] }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 border-l-4 border-l-amber-500">
            <span class="text-xs text-slate-400 font-medium block">Sedang Disewa</span>
            <span class="text-3xl font-extrabold text-amber-600 mt-1 block">{{ $stats['rented_cars'] }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 border-l-4 border-l-indigo-500">
            <span class="text-xs text-slate-400 font-medium block">Kategori Unit</span>
            <span class="text-3xl font-extrabold text-indigo-600 mt-1 block">{{ $stats['total_categories'] }}</span>
        </div>
        </div>
        <div>
            <button @click="showAddModal = true" class="px-5 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-500/25 transition flex items-center gap-2 whitespace-nowrap">
                <i class="bi bi-plus-lg"></i> Tambah Mobil
            </button>
        </div>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 uppercase text-xs font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-4 px-6">Foto & Unit</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6">Plat Nomor</th>
                        <th class="py-4 px-6">Transmisi / BBM</th>
                        <th class="py-4 px-6">Harga / Hari</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($cars as $car)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $car->image_asset }}" class="w-14 h-10 rounded-xl object-cover bg-slate-100">
                                    <div>
                                        <strong class="text-slate-900 font-bold block">{{ $car->name }}</strong>
                                        <span class="text-xs text-slate-400">{{ $car->brand }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-medium rounded-lg border border-slate-200">
                                    {{ $car->category->name }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 bg-slate-900 text-white text-xs font-bold rounded-lg">{{ $car->plat_nomor }}</span>
                            </td>
                            <td class="py-4 px-6 text-xs">
                                <div class="font-medium text-slate-700">{{ $car->transmission }}</div>
                                <div class="text-slate-400">{{ $car->fuel_type }} ({{ $car->seats }} Kursi)</div>
                            </td>
                            <td class="py-4 px-6 font-bold text-blue-600">
                                {{ $car->formatted_price }}
                            </td>
                            <td class="py-4 px-6">
                                @if($car->status === 'Tersedia')
                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-full border border-emerald-200">Tersedia</span>
                                @elseif($car->status === 'Disewa')
                                    <span class="px-2.5 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-full border border-amber-200">Disewa</span>
                                @else
                                    <span class="px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-bold rounded-full border border-slate-200">Perawatan</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button @click="editModalCar = {{ json_encode($car) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition" title="Edit Data">
                                        <i class="bi bi-pencil-square text-base"></i>
                                    </button>

                                    <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-xl transition" title="Hapus Data">
                                            <i class="bi bi-trash text-base"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada data mobil yang tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Add Car Tailwind -->
    <div x-show="showAddModal" x-transition class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-slate-100 relative">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-900">Tambah Unit Mobil Baru</h3>
                <button @click="showAddModal = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
            </div>
            
            <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Mobil</label>
                        <input type="text" name="name" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm" placeholder="Contoh: Fortuner GR Sport">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Brand / Merk</label>
                        <input type="text" name="brand" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm" placeholder="Contoh: Toyota">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori</label>
                        <select name="category_id" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Plat Nomor</label>
                        <input type="text" name="plat_nomor" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm" placeholder="Contoh: B 7777 ABC">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Transmisi</label>
                        <select name="transmission" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Automatic">Automatic</option>
                            <option value="Manual">Manual</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Bahan Bakar</label>
                        <select name="fuel_type" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Bensin">Bensin</option>
                            <option value="Diesel">Diesel</option>
                            <option value="Listrik">Listrik</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kapasitas Kursi</label>
                        <input type="number" name="seats" required value="7" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Harga / Hari (Rp)</label>
                        <input type="number" name="price_per_day" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm" placeholder="500000">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Unit</label>
                        <select name="status" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Disewa">Disewa</option>
                            <option value="Perawatan">Perawatan</option>
                        </select>
                    </div>

                    <!-- Upload File Gambar Lokal -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Upload File Foto (Ke public/images/cars)</label>
                        <input type="file" name="image" accept="image/*" class="w-full px-3.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Atau URL Foto (Opsional)</label>
                        <input type="text" name="image_url" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm" placeholder="images/cars/avanza.jpg atau https://...">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Unit</label>
                        <textarea name="description" rows="2" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm" placeholder="Kondisi kendaraan..."></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 font-semibold text-xs rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-500/20">Simpan Mobil</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Car Tailwind -->
    <template x-if="editModalCar">
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-slate-100 relative">
                <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                    <h3 class="text-xl font-bold text-slate-900">Edit Data Mobil - <span x-text="editModalCar.name"></span></h3>
                    <button @click="editModalCar = null" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
                </div>
                
                <form :action="'/admin/cars/' + editModalCar.id" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Mobil</label>
                            <input type="text" name="name" :value="editModalCar.name" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Brand / Merk</label>
                            <input type="text" name="brand" :value="editModalCar.brand" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori</label>
                            <select name="category_id" x-model="editModalCar.category_id" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Plat Nomor</label>
                            <input type="text" name="plat_nomor" :value="editModalCar.plat_nomor" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Transmisi</label>
                            <select name="transmission" x-model="editModalCar.transmission" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                                <option value="Manual">Manual</option>
                                <option value="Automatic">Automatic</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Bahan Bakar</label>
                            <select name="fuel_type" x-model="editModalCar.fuel_type" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                                <option value="Bensin">Bensin</option>
                                <option value="Diesel">Diesel</option>
                                <option value="Listrik">Listrik</option>
                                <option value="Hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kapasitas Kursi</label>
                            <input type="number" name="seats" :value="editModalCar.seats" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Harga / Hari (Rp)</label>
                            <input type="number" name="price_per_day" :value="editModalCar.price_per_day" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Unit</label>
                            <select name="status" x-model="editModalCar.status" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                                <option value="Tersedia">Tersedia</option>
                                <option value="Disewa">Disewa</option>
                                <option value="Perawatan">Perawatan</option>
                            </select>
                        </div>

                        <!-- Upload File Gambar Lokal -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Upload File Foto Baru</label>
                            <input type="file" name="image" accept="image/*" class="w-full px-3.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Path / URL Foto Saat Ini</label>
                            <input type="text" name="image_url" :value="editModalCar.image_url" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Unit</label>
                            <textarea name="description" x-text="editModalCar.description" rows="2" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                        <button type="button" @click="editModalCar = null" class="px-4 py-2 bg-slate-100 text-slate-600 font-semibold text-xs rounded-xl">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-500/20">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>
@endsection
