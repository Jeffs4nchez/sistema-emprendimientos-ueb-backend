<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parroquias', function (Blueprint $table) {
            $table->id('id_parroquia');
            $table->string('nombre', 100);
            $table->unsignedBigInteger('id_canton');
            $table->foreign('id_canton')->references('id_canton')->on('cantones')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parroquias');
    }
};
