<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->enum('metode', ['transfer', 'cod'])->default('transfer');
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('bukti_transfer')->nullable(); // path file di storage/app/public/payments
            $table->enum('status', ['menunggu_verifikasi', 'terverifikasi', 'ditolak'])
                  ->default('menunggu_verifikasi');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};