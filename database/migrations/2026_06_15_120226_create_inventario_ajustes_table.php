<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventario_ajustes', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('inventario_id')->constrained('inventarios')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            
            $table->enum('tipo', ['entrada', 'salida']);
            $table->integer('cantidad');
            $table->text('motivo');
            $table->integer('stock_anterior');
            $table->integer('stock_posterior');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventario_ajustes');
    }
};
