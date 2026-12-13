<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Adiciona o caminho da imagem do produto.
        Schema::table('produtos', function (Blueprint $table): void {
            $table->string('imagem')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table): void {
            $table->dropColumn('imagem');
        });
    }
};