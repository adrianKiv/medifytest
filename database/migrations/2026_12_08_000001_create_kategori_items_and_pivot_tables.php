<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_items', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode', 100)->unique();
            $table->timestamps();
        });

        Schema::create('kategori_item_master_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_item_id')->constrained('kategori_items')->cascadeOnDelete();
            $table->foreignId('master_item_id')->constrained('master_items')->cascadeOnDelete();
            $table->unique(['kategori_item_id', 'master_item_id'], 'kategori_master_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_item_master_item');
        Schema::dropIfExists('kategori_items');
    }
};
