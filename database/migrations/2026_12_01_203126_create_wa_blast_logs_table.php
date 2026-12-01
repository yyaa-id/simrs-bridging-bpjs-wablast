<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('wa_blast_logs', function (Blueprint $table) {
            $table->id();
            $table->string('kodebooking')->nullable();
            $table->string('cabang')->default('RSU Queen Latifa Yogyakarta');
            $table->string('phone');
            $table->string('name');
            $table->dateTime('appointment_date');
            $table->string('status_kirim')->default('Terkirim'); // Terkirim | Simulasi | Gagal
            $table->string('status_kedatangan')->default('Belum Datang'); // Belum Datang | Hadir | Terlambat | Dijadwal Ulang
            $table->integer('reminder_count')->default(0);
            $table->text('pesan');
            $table->text('tindakan_terlambat')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('wa_blast_logs');
    }
};