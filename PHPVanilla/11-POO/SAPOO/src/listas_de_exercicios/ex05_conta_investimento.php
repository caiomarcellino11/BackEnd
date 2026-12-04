<?php

declare(strict_types=1);

require_once __DIR__ . '/ContaBancaria.php';
require_once __DIR__ . '/ContaCorrente.php';

class ContaInvestimento extends ContaBancaria
{
    private float $capitalInvestido = 0.0;
    private ?DateTimeImmutable $dataAplicacao = null;

    public function __construct(
        Titular $titular,
        private readonly ContaCorrente $contaCorrente
    ) {
        parent::__construct($titular);

        if ($titular->getCpf() !== $contaCorrente->getTitular()->getCpf()) {
            throw new OperacaoNaoPermitidaException(
                'A conta corrente deve pertencer ao mesmo titular.'
            );
        }
    }

    // Retorna a data atual no horário de Brasília.
    private function obterDataAtual(): DateTimeImmutable
    {
        return new DateTimeImmutable(
            'today',
            new DateTimeZone('America/Sao_Paulo')
        );
    }

    // Registra o capital aplicado.
    public function depositar(float $valor): void
    {
        parent::depositar($valor);

        $this->capitalInvestido += $valor;
        $this->dataAplicacao = $this->obterDataAtual();
    }

    // Transfere automaticamente o valor da conta corrente.
    public function aplicar(float $valor): void
    {
        $this->contaCorrente->transferir($this, $valor);
    }

    // Simula os rendimentos obtidos pelo investimento.
    public function registrarRendimento(float $valor): void
    {
        if ($this->getSaldo() <= 0) {
            throw new OperacaoNaoPermitidaException(
                'Não existe investimento ativo.'
            );
        }

        parent::depositar($valor);
    }

    // Retorna o capital originalmente investido.
    public function getCapitalInvestido(): float
    {
        return $this->capitalInvestido;
    }

    // Retorna os rendimentos acumulados.
    public function getRendimentos(): float
    {
        return max(
            0.0,
            round($this->getSaldo() - $this->capitalInvestido, 2)
        );
    }

    // Calcula o tempo da aplicação em dias.
    private function calcularDiasAplicacao(): int
    {
        if ($this->dataAplicacao === null) {
            return 0;
        }

        return (int) $this->dataAplicacao
            ->diff($this->obterDataAtual())
            ->days;
    }

    // Define a taxa regressiva de administração.
    public function getTaxaAdministracao(): float
    {
        return match (true) {
            $this->getSaldo() >= 5000 => 0.005,
            $this->getSaldo() >= 1000 => 0.01,
            default => 0.02
        };
    }

    // Define a alíquota regressiva do Imposto de Renda.
    private function calcularAliquotaIR(int $dias): float
    {
        return match (true) {
            $dias <= 180 => 0.225,
            $dias <= 360 => 0.20,
            $dias <= 720 => 0.175,
            default => 0.15
        };
    }

    // Calcula uma alíquota simplificada de IOF.
    private function calcularAliquotaIOF(int $dias): float
    {
        return max(0.0, (30 - $dias) * 0.03);
    }

    // Calcula os descontos antes de realizar o resgate.
    public function simularResgate(float $valor): array
    {
        $this->validarValor($valor);
        $this->validarSaldo($valor);

        $dias = $this->calcularDiasAplicacao();
        $proporcao = $valor / $this->getSaldo();
        $capital = round($this->capitalInvestido * $proporcao, 2);
        $rendimento = max(0.0, round($valor - $capital, 2));
        $taxa = round($valor * $this->getTaxaAdministracao(), 2);
        $iof = round($rendimento * $this->calcularAliquotaIOF($dias), 2);
        $ir = round(
            ($rendimento - $iof) * $this->calcularAliquotaIR($dias),
            2
        );
        $liquido = round($valor - $taxa - $iof - $ir, 2);

        return compact('capital', 'rendimento', 'taxa', 'iof', 'ir', 'liquido');
    }

    // Realiza o resgate e credita o valor líquido na conta corrente.
    public function resgatar(float $valor): void
    {
        try {
            $calculo = $this->simularResgate($valor);
            $this->validarValor($calculo['liquido']);
        } catch (DomainException $erro) {
            $this->registrarTransacao('Resgate', $valor, false);
            throw $erro;
        }

        $this->debitar($valor, 'Resgate');

        $this->capitalInvestido = max(
            0.0,
            round($this->capitalInvestido - $calculo['capital'], 2)
        );

        $this->contaCorrente->depositar($calculo['liquido']);
    }

    // Sobrescreve o método abstrato da classe bancária.
    public function sacar(float $valor): void
    {
        $this->resgatar($valor);
    }

    // Impede transferências que não respeitem as regras de resgate.
    public function transferir(
        ContaBancaria $destino,
        float $valor
    ): void {
        if ($destino !== $this->contaCorrente) {
            $this->registrarTransacao('Transferencia', $valor, false);

            throw new OperacaoNaoPermitidaException(
                'Resgates permitidos apenas para a conta corrente vinculada.'
            );
        }

        $this->resgatar($valor);
    }
}

// ==================================================
// TESTES DO EXERCÍCIO 5
// ==================================================

// Formata valores monetários para apresentação.
function formatarMoeda(float $valor): string
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

// Criando o titular.
$titular = new Titular('Cliente Teste', '11111111111');

// Criando a conta corrente.
$contaCorrente = new ContaCorrente($titular);

// Criando a conta investimento vinculada.
$contaInvestimento = new ContaInvestimento(
    $titular,
    $contaCorrente
);

echo '========================================' . PHP_EOL;
echo '        MODULO DE INVESTIMENTOS' . PHP_EOL;
echo '========================================' . PHP_EOL;

try {
    // Depositando dinheiro na conta corrente.
    $contaCorrente->depositar(3000);

    echo PHP_EOL . '===== SALDO INICIAL =====' . PHP_EOL;

    echo 'Conta corrente: ';
    echo formatarMoeda($contaCorrente->getSaldo()) . PHP_EOL;

    // Realizando uma aplicação automática.
    $contaInvestimento->aplicar(2000);

    echo PHP_EOL . '===== APLICACAO REALIZADA =====' . PHP_EOL;

    echo 'Conta corrente: ';
    echo formatarMoeda($contaCorrente->getSaldo()) . PHP_EOL;

    echo 'Conta investimento: ';
    echo formatarMoeda($contaInvestimento->getSaldo()) . PHP_EOL;

    // Simulando rendimentos acumulados.
    $contaInvestimento->registrarRendimento(400);

    echo PHP_EOL . '===== RENDIMENTOS =====' . PHP_EOL;

    echo 'Capital investido: ';
    echo formatarMoeda(
        $contaInvestimento->getCapitalInvestido()
    ) . PHP_EOL;

    echo 'Rendimentos acumulados: ';
    echo formatarMoeda(
        $contaInvestimento->getRendimentos()
    ) . PHP_EOL;

    echo 'Saldo acumulado: ';
    echo formatarMoeda(
        $contaInvestimento->getSaldo()
    ) . PHP_EOL;

    // Simulando o resgate antes da confirmação.
    $valorResgate = 1200;
    $calculo = $contaInvestimento->simularResgate($valorResgate);

    echo PHP_EOL . '===== SIMULACAO DE RESGATE =====' . PHP_EOL;

    echo 'Valor solicitado: ';
    echo formatarMoeda($valorResgate) . PHP_EOL;

    echo 'Capital resgatado: ';
    echo formatarMoeda($calculo['capital']) . PHP_EOL;

    echo 'Rendimento proporcional: ';
    echo formatarMoeda($calculo['rendimento']) . PHP_EOL;

    echo 'Taxa de administracao: ';
    echo formatarMoeda($calculo['taxa']) . PHP_EOL;

    echo 'IOF: ';
    echo formatarMoeda($calculo['iof']) . PHP_EOL;

    echo 'Imposto de Renda: ';
    echo formatarMoeda($calculo['ir']) . PHP_EOL;

    echo 'Valor liquido: ';
    echo formatarMoeda($calculo['liquido']) . PHP_EOL;

    // Confirmando o resgate.
    $contaInvestimento->resgatar($valorResgate);

    echo PHP_EOL . '===== RESGATE CONCLUIDO =====' . PHP_EOL;

    echo 'Conta corrente: ';
    echo formatarMoeda($contaCorrente->getSaldo()) . PHP_EOL;

    echo 'Conta investimento: ';
    echo formatarMoeda($contaInvestimento->getSaldo()) . PHP_EOL;
} catch (DomainException $erro) {
    echo 'Erro: ' . $erro->getMessage() . PHP_EOL;
}

// Testando um resgate superior ao saldo.
echo PHP_EOL . '===== TESTE DE SALDO INSUFICIENTE =====' . PHP_EOL;

try {
    $contaInvestimento->resgatar(10000);
} catch (SaldoInsuficienteException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// Testando um resgate com valor negativo.
echo PHP_EOL . '===== TESTE DE VALOR INVALIDO =====' . PHP_EOL;

try {
    $contaInvestimento->resgatar(-100);
} catch (ValorInvalidoException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// Testando transferência para terceiros.
echo PHP_EOL . '===== TESTE DE TRANSFERENCIA =====' . PHP_EOL;

$outroTitular = new Titular('Outro Cliente', '22222222222');
$contaTerceiro = new ContaCorrente($outroTitular);

try {
    $contaInvestimento->transferir($contaTerceiro, 100);
} catch (OperacaoNaoPermitidaException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// Apresentando o histórico de transações.
echo PHP_EOL . '===== EXTRATO DE INVESTIMENTOS =====' . PHP_EOL;

printf(
    "%-15s %12s %-19s %-10s\n",
    'TIPO',
    'VALOR (R$)',
    'DATA E HORA',
    'STATUS'
);

echo str_repeat('-', 65) . PHP_EOL;

foreach ($contaInvestimento->getExtrato() as $transacao) {
    printf(
        "%-15s %12s %-19s %-10s\n",
        $transacao->getTipo(),
        number_format($transacao->getValor(), 2, ',', '.'),
        $transacao->getDataHora()->format('d/m/Y H:i:s'),
        $transacao->getSucesso() ? 'SUCESSO' : 'RECUSADA'
    );
}

echo str_repeat('-', 65) . PHP_EOL;

echo 'Saldo consolidado: ';
echo formatarMoeda($contaInvestimento->getSaldo()) . PHP_EOL;