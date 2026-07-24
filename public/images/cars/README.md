# 🚗 Cara Meletakkan Foto Mobil di Folder Lokal (public/images/cars)

## 1. Lokasi Folder Gambar

Semua foto mobil lokal disimpan di dalam folder berikut:

```
c:\Users\refafatur\Laravel\bnsp\public\images\cars\
```

## 2. Nama File Gambar Default (Seeder)

Seeder aplikasi menggunakan nama file berikut untuk 5 armada mobil contoh:

| Nama File              | Mobil                     |
|------------------------|---------------------------|
| `avanza.jpg`           | Toyota Avanza Veloz 1.5   |
| `pajero.jpg`           | Mitsubishi Pajero Sport   |
| `civic.jpg`            | Honda Civic RS Turbo      |
| `ioniq.jpg`            | Hyundai Ioniq 5           |
| `zenix.jpg`            | Toyota Innova Zenix Hybrid|
| `default.jpg`          | Gambar default/placeholder|

> Letakkan foto mobil Anda di folder tersebut menggunakan nama file yang sesuai.

## 3. Cara Upload via Form Admin

Anda bisa upload foto baru secara langsung melalui halaman admin:

1. Login ke `/login`
2. Masuk ke `/admin/cars`
3. Klik **Tambah Mobil Baru** atau **Edit** pada data mobil
4. Pilih file foto dari komputer Anda (Input file upload tersedia di form)
5. File akan otomatis tersimpan ke `public/images/cars/` dengan nama unik

## 4. Format Path di Database

Saat foto diupload via form admin, path yang tersimpan ke database adalah:

```
images/cars/namafile.jpg
```

Sistem akan otomatis menampilkannya dengan `asset('images/cars/namafile.jpg')`.

## 5. Prioritas Penampilan Gambar

Logika di `Car::getImageAssetAttribute()` (OOP Accessor) bekerja dengan urutan:

1. Jika `image_url` **kosong** → tampilkan `public/images/cars/default.jpg`
2. Jika `image_url` **dimulai dengan `http://` atau `https://`** → gunakan URL eksternal langsung
3. Selain itu → anggap sebagai path lokal dan tampilkan `asset('images/cars/nama.jpg')`
