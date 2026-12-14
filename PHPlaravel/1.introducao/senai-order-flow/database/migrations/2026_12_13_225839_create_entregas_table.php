<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entregas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pedido_id')
                ->constrained('pedidos')->cascadeOnDelete();
            $table->string('codigo_rastreio', 30)->unique();
            $table->string('motorista', 120);
            $table->string('status', 20)->default('AGUARDANDO');
            $table->date('previsao_entrega');
            $table->timestamp('entregue_em')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entregas');
    }
};