<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->string('kode_transaksi')->unique(); // dipakai sebagai order_id Midtrans
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('paket_id')->nullable()->constrained('pakets')->nullOnDelete();
        $table->unsignedInteger('jumlah');
        $table->string('snap_token')->nullable();
        $table->string('metode_pembayaran')->nullable(); // diisi dari webhook
        $table->enum('status', ['Pending', 'Lunas', 'Gagal', 'Kadaluarsa'])->default('Pending');
        $table->dateTime('tanggal_bayar')->nullable();
        $table->date('tanggal_mulai')->nullable();
        $table->date('tanggal_berakhir')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('transaksis');
}
};
