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
        Schema::create('pangkalans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pangkalan');
            $table->text('alamat')->nullable();
            $table->string('kecamatan')->nullable();
            $table->double('latitude');
            $table->double('longitude');
            $table->integer('stok_lpg')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pangkalans');
    }
};
