<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_acara');
            $table->text('alamat');
            $table->string('no_hp')->nullable();
            $table->text('catatan')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'diproses', 'selesai', 'dibatalkan'])
                  ->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};