<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');
            $table->string('kategori');  // Light Meals, Big Meals, dll.
            $table->integer('harga');    // dalam satuan rupiah (misal: 10000)
            $table->text('deskripsi')->nullable();
            $table->string('image_path')->nullable(); // opsional foto menu
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};