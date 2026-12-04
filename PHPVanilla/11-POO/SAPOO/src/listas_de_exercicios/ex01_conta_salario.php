<?php

declare(strict_types=1);

require_once __DIR__ . '/ContaBancaria.php';
require_once __DIR__ . '/ContaCorrente.php';

class ContaSalario extends ContaBancaria
{
    private int $quantidadeSaques = 0;
    private string $mesSaques = '';

    private const LIMITE_SAQUES_GRATUITOS = 2;
    private const TAXA_SAQUE = 4.00;

    public function __construct(
        Titular $titular,
        private readonly string $cnpjEmpregador,
        private readonly string $hashSenhaEmpregador
    ) {
        parent::__construct($titular);
    }

    // Verifica as credenciais do empregador.
    private function empregadorAutenticado(
        ?string $cnpj,
        ?string $senha
    ): bool {
        return $cnpj === $this->cnpjEmpregador
            && $senha !== null
            && password_verify($senha, $this->hashSenhaEmpregador);
    }

    // Permite depósitos apenas do empregador autenticado.
    public function depositar(
        float $valor,
        ?string $cnpj = null,
        ?string $senha = null
    ): void {
        try {
            $this->validarValor($valor);

            if (!$this->empregadorAutenticado($cnpj, $senha)) {
                throw new OperacaoNaoPermitidaException(
                    'Empregador não autorizado.'
                );
            }
        } catch (DomainException $erro) {
            $this->registrarTransacao('Deposito', $valor, false);
            throw $erro;
        }

        parent::depositar($valor);
    }

    // Reinicia a contagem quando começa um novo mês.
    private function atualizarMes(): void
    {
        $data = new DateTimeImmutable(
            'now',
            new DateTimeZone('America/Sao_Paulo')
        );

        $mesAtual = $data->format('Y-m');

        if ($this->mesSaques !== $mesAtual) {
            $this->mesSaques = $mesAtual;
            $this->quantidadeSaques = 0;
        }
    }

    // Calcula a taxa conforme os saques realizados.
    private function calcularTaxa(): float
    {
        return $this->quantidadeSaques >= self::LIMITE_SAQUES_GRATUITOS
            ? self::TAXA_SAQUE
            : 0.0;
    }

    // Realiza o saque e registra tentativas inválidas.
    public function sacar(float $valor): void
    {
        try {
            $this->validarValor($valor);
        } catch (ValorInvalidoException $erro) {
            $this->registrarTransacao('Saque', $valor, false);
            throw $erro;
        }

        $this->atualizarMes();

        $taxa = $this->calcularTaxa();

        $this->debitar($valor + $taxa);

        $this->quantidadeSaques++;
    }

    // Restringe transferências ao mesmo titular.
    public function transferir(
        ContaBancaria $destino,
        float $valor
    ): void {
        if (
            $this->getTitular()->getCpf() !==
            $destino->getTitular()->getCpf()
        ) {
            $this->registrarTransacao('Transferencia', $valor, false);

            throw new OperacaoNaoPermitidaException(
                'Transferência para terceiros não permitida.'
            );
        }

        parent::transferir($destino, $valor);
    }
}

// ==================================================
// TESTES DO EXERCÍCIO 1
// ==================================================

// Criando os titulares.
$titular = new Titular('Cliente Teste', '11111111111');
$terceiro = new Titular('Outro Cliente', '22222222222');

// Credenciais fictícias para teste.
$cnpj = '12345678000199';
$senha = 'SenhaDeTeste123';
$hash = password_hash($senha, PASSWORD_DEFAULT);

// Criando as contas.
$contaSalario = new ContaSalario($titular, $cnpj, $hash);
$contaCorrente = new ContaCorrente($titular);
$contaTerceiro = new ContaCorrente($terceiro);

// Testando depósito autorizado, saques e transferência.
try {
    $contaSalario->depositar(1000, $cnpj, $senha);

    $contaSalario->sacar(100);
    $contaSalario->sacar(100);
    $contaSalario->sacar(100);

    echo 'Saldo após os saques: R$ ';
    echo number_format($contaSalario->getSaldo(), 2, ',', '.');
    echo PHP_EOL;

    $contaSalario->transferir($contaCorrente, 100);

    echo 'Transferência realizada com sucesso.' . PHP_EOL;

    echo 'Saldo final: R$ ';
    echo number_format($contaSalario->getSaldo(), 2, ',', '.');
    echo PHP_EOL;
} catch (DomainException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// Testando transferência para terceiros.
try {
    $contaSalario->transferir($contaTerceiro, 50);
} catch (DomainException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// Testando depósito não autorizado.
try {
    $contaSalario->depositar(
        500,
        '00000000000000',
        'incorreta'
    );
} catch (DomainException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// ==================================================
// VERIFICAÇÃO DO HISTÓRICO DE TRANSAÇÕES
// ==================================================

echo PHP_EOL . '===== HISTORICO DE TRANSACOES =====' . PHP_EOL;

foreach ($contaSalario->getExtrato() as $transacao) {
    printf(
        "%-15s %12s %-19s %-10s\n",
        $transacao->getTipo(),
        number_format($transacao->getValor(), 2, ',', '.'),
        $transacao->getDataHora()->format('d/m/Y H:i:s'),
        $transacao->getSucesso() ? 'SUCESSO' : 'RECUSADA'
    );
}

echo PHP_EOL;
echo 'Saldo consolidado: R$ ';
echo number_format($contaSalario->getSaldo(), 2, ',', '.');
echo PHP_EOL;