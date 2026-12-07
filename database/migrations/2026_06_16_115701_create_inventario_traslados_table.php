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
        Schema::create('inventario_traslados', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventario_origen_id')->constrained('inventarios')->onDelete('cascade');
            $table->foreignId('inventario_destino_id')->nullable()->constrained('inventarios')->nullOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('usuario_receptor_id')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('sucursal_origen_id')->constrained('sucursals')->onDelete('cascade');
            $table->foreignId('sucursal_destino_id')->constrained('sucursals')->onDelete('cascade');

            $table->integer('cantidad');
            $table->text('motivo')->nullable();
            $table->enum('estado', ['pendiente', 'en_transito', 'recibido', 'cancelado'])->default('pendiente');

            $table->timestamp('fecha_traslado')->nullable();
            $table->timestamp('fecha_recepcion')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario_traslados');
    }
};
