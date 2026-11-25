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
        Schema::create('orden_servicos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo');
            $table->string('titulo');
            $table->foreignId('equipamento_id')->constrained('equipamentos')->restrictOnDelete();
            $table->string('tipo');
            $table->string('prioridade');
            $table->string('status');
            $table->string('tecnico');
            $table->dateTime('data_abertura');
            $table->dateTime('prazo_limite')->nullable();
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orden_servicos');
    }
};
