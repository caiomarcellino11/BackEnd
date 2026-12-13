<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfis_financeiros', function (Blueprint $table): void {
            $table->id();

            // Cada cliente possui apenas um perfil financeiro.
            $table->foreignId('cliente_id')
                ->unique()
                ->constrained('clientes')
                ->cascadeOnDelete();

            $table->decimal('limite_credito', 12, 2)->default(50000);
            $table->integer('dias_faturamento')->default(30);
            $table->string('status_credito', 20)->default('APROVADO');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfis_financeiros');
    }
};