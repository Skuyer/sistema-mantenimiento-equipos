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
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->string('nombre_equipo');
            $table->string('tipo_equipo');
            $table->string('marca');
            $table->text('accesorios_entregados')->nullable();
            $table->date('fecha_recibido');
            $table->date('fecha_entregado')->nullable();
            $table->boolean('eliminacion_solicitada')->default(false);
            $table->timestamps();
            $table->softDeletes();  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
