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
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id();
            $table-> string ('tag')->unique();
            $table-> string ('nome');
            $table-> string ('setor');
            $table-> string ('criticidade', 20);
            $table-> string ('status', 20)->default('OPERANDO');
            $table->timestamps();//create_at
            //quando  atualizar uma informação
            //update_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};
