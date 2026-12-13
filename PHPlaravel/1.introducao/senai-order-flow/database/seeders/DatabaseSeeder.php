<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Cliente;
use App\Models\PerfilFinanceiro;
use App\Models\Pedido;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $produtos = $this->criarProdutos();
        $clientes = $this->criarClientes();

        $this->criarPedidos($clientes, $produtos);
    }

    // Cria as categorias e os produtos industriais.
    private function criarProdutos(): array
    {
        $usinagem = Categoria::create([
            'nome' => 'Usinagem de Precisão',
            'slug' => 'usinagem-precisao'
        ]);

        $robotica = Categoria::create([
            'nome' => 'Automação Robótica',
            'slug' => 'automacao-robotica'
        ]);

        return [
            Produto::create(['categoria_id' => $usinagem->id, 'sku' => 'PRD-0501',
                'nome' => 'Fresa Metal Duro 12mm', 'preco' => 180, 'estoque' => 50]),
            Produto::create(['categoria_id' => $usinagem->id, 'sku' => 'PRD-0502',
                'nome' => 'Broca Canhoneira HSS', 'preco' => 240, 'estoque' => 30]),
            Produto::create(['categoria_id' => $robotica->id, 'sku' => 'PRD-0801',
                'nome' => 'Sensor Indutivo PNP M12', 'preco' => 320, 'estoque' => 80])
        ];
    }

    // Cria os clientes e seus respectivos perfis financeiros.
    private function criarClientes(): array
    {
        $autoTech = Cliente::create([
            'razao_social' => 'AutoTech Montadora S/A',
            'cnpj' => '12.345.678/0001-90',
            'email' => 'suprimentos@autotech.com',
            'telefone' => '(11) 4002-8922'
        ]);

        $metalurgica = Cliente::create([
            'razao_social' => 'Metalúrgica Precision Tech',
            'cnpj' => '98.765.432/0001-10',
            'email' => 'compras@precisiontech.com',
            'telefone' => '(19) 3881-4500'
        ]);

        $this->criarPerfisFinanceiros($autoTech, $metalurgica);

        return [$autoTech, $metalurgica];
    }

    // Define os limites de crédito dos clientes.
    private function criarPerfisFinanceiros(
        Cliente $autoTech,
        Cliente $metalurgica
    ): void {
        PerfilFinanceiro::create([
            'cliente_id' => $autoTech->id,
            'limite_credito' => 250000,
            'dias_faturamento' => 45,
            'status_credito' => 'VIP'
        ]);

        PerfilFinanceiro::create([
            'cliente_id' => $metalurgica->id,
            'limite_credito' => 80000,
            'dias_faturamento' => 30,
            'status_credito' => 'APROVADO'
        ]);
    }

    // Cria os pedidos industriais.
    private function criarPedidos(array $clientes, array $produtos): void
    {
        $pedido1 = Pedido::create([
            'cliente_id' => $clientes[0]->id,
            'numero_pedido' => 'PED-2026-001',
            'status' => 'APROVADO',
            'data_pedido' => '2026-11-10',
            'valor_total' => 6400
        ]);

        $pedido2 = Pedido::create([
            'cliente_id' => $clientes[1]->id,
            'numero_pedido' => 'PED-2026-002',
            'status' => 'PENDENTE',
            'data_pedido' => '2026-11-12',
            'valor_total' => 3600
        ]);

        $this->vincularProdutos($pedido1, $pedido2, $produtos);
    }

    // Vincula os produtos aos pedidos pela tabela pivô.
    private function vincularProdutos(
        Pedido $pedido1,
        Pedido $pedido2,
        array $produtos
    ): void {
        $pedido1->produtos()->attach([
            $produtos[0]->id => [
                'quantidade' => 20,
                'preco_unitario' => 180
            ],
            $produtos[2]->id => [
                'quantidade' => 10,
                'preco_unitario' => 280
            ]
        ]);

        $pedido2->produtos()->attach([
            $produtos[1]->id => [
                'quantidade' => 15,
                'preco_unitario' => 240
            ]
        ]);
    }
}