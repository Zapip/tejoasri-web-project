<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_desa')->default('Tejoasri');
            $table->string('alamat_desa')->default('Desa Tejoasri, Kec. Laren, Kab. Lamongan, Jawa Timur');
            $table->string('operator_whatsapp')->default('6281234567890');
            $table->string('email_desa')->default('info@tejoasri.desa.id');
            $table->text('deskripsi_situs')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
