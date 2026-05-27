<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playstations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('rental_id')
                ->constrained('rentals')
                ->onDelete('cascade');

            $table->string('nomor_ps');
            $table->string('tipe_ps');

            $table->decimal('harga_per_jam', 10, 2);

            $table->enum('status', [
                'tersedia',
                'maintenance'
            ])->default('tersedia');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playstations');
    }
};