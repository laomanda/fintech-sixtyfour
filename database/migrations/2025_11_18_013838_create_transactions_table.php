<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->string('kode_transaksi')->unique();

            $table->unsignedBigInteger('kasir_id');

            $table->string('customer_nama');
            $table->string('customer_no_hp');

            $table->unsignedBigInteger('total');

            $table->enum('metode_pembayaran', ['cash', 'qris']);
            $table->enum('status', ['selesai', 'batal'])->default('selesai');

            $table->timestamps();

            $table->foreign('kasir_id')
                ->references('id')->on('users')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
