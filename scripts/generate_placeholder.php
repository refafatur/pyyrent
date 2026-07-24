<?php
/**
 * Script untuk mengunduh dan menyimpan gambar default placeholder
 * ke folder public/images/cars/default.jpg
 *
 * Jalankan: php artisan tinker (kemudian paste perintah di bawah)
 * Atau simpan file ini dan jalankan langsung via php
 */

$defaultImagePath = __DIR__ . '/../public/images/cars/default.jpg';

if (!file_exists($defaultImagePath)) {
    // Buat gambar placeholder 800x600 abu-abu polos dengan GD
    if (function_exists('imagecreatetruecolor')) {
        $w = 800; $h = 500;
        $img = imagecreatetruecolor($w, $h);
        $bg = imagecolorallocate($img, 226, 232, 240);    // slate-200
        $fg = imagecolorallocate($img, 148, 163, 184);   // slate-400
        $text = imagecolorallocate($img, 100, 116, 139);  // slate-500

        imagefill($img, 0, 0, $bg);

        // Draw car outline icon shape
        $cx = $w / 2;
        $cy = $h / 2;

        // Body
        imagefilledrectangle($img, $cx - 150, $cy - 40, $cx + 150, $cy + 40, $fg);
        // Roof
        imagefilledrectangle($img, $cx - 90, $cy - 85, $cx + 90, $cy - 40, $fg);
        // Wheels
        imagefilledellipse($img, $cx - 95, $cy + 45, 70, 70, $text);
        imagefilledellipse($img, $cx + 95, $cy + 45, 70, 70, $text);
        imagefilledellipse($img, $cx - 95, $cy + 45, 35, 35, $bg);
        imagefilledellipse($img, $cx + 95, $cy + 45, 35, 35, $bg);

        imagejpeg($img, $defaultImagePath, 85);
        imagedestroy($img);
        echo "Gambar default berhasil dibuat.\n";
    } else {
        // Jika GD tidak tersedia, buat file kosong valid
        file_put_contents($defaultImagePath, '');
        echo "GD tidak tersedia. File placeholder kosong dibuat.\n";
    }
} else {
    echo "Gambar default sudah ada.\n";
}
