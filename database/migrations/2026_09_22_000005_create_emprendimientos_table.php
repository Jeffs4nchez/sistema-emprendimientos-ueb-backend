<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprendimientos', function (Blueprint $table) {
            $table->id('id_emprendimiento');
            $table->string('nombre', 150);
            $table->text('biografia')->nullable();
            $table->boolean('activo')->default(true);
            $table->unsignedBigInteger('id_parroquia');
            $table->unsignedBigInteger('id_subseccion');
            $table->foreign('id_parroquia')->references('id_parroquia')->on('parroquias')->onDelete('cascade');
            $table->foreign('id_subseccion')->references('id_subseccion')->on('subsecciones')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprendimientos');
    }
};
