<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('no_hp');
            $table->string('paket')->nullable();
            $table->string('durasi')->nullable();
            $table->date('mulai')->nullable();
            $table->date('berakhir')->nullable();
            $table->enum('status', ['Aktif', 'Expired', 'Belum Aktif'])->default('Belum Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};