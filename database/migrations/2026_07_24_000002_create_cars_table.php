<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('brand');
            $table->string('plat_nomor')->unique();
            $table->enum('transmission', ['Manual', 'Automatic']);
            $table->enum('fuel_type', ['Bensin', 'Diesel', 'Listrik', 'Hybrid']);
            $table->integer('seats')->default(5);
            $table->decimal('price_per_day', 12, 2);
            $table->string('image_url')->nullable();
            $table->enum('status', ['Tersedia', 'Disewa', 'Perawatan'])->default('Tersedia');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
