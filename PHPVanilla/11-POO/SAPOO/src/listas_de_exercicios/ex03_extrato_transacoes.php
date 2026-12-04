<?php

declare(strict_types=1);

require_once __DIR__ . '/ContaCorrente.php';

// Exibe o histórico de movimentações da conta.
function exibirExtrato(ContaBancaria $conta): void
{
    echo PHP_EOL . '===== EXTRATO BANCARIO =====' . PHP_EOL;
    echo str_repeat('-', 65) . PHP_EOL;

    printf(
        "%-15s %12s %-19s %-10s\n",
        'TIPO', 'VALOR (R$)', 'DATA E HORA', 'STATUS'
    );

    foreach ($conta->getExtrato() as $transacao) {
        printf(
            "%-15s %12s %-19s %-10s\n",
            $transacao->getTipo(),
            number_format($transacao->getValor(), 2, ',', '.'),
            $transacao->getDataHora()->format('d/m/Y H:i:s'),
            $transacao->getSucesso() ? 'SUCESSO' : 'RECUSADA'
        );
    }

    echo str_repeat('-', 65) . PHP_EOL;
    echo 'Saldo final: R$ ';
    echo number_format($conta->getSaldo(), 2, ',', '.') . PHP_EOL;
}

// Criando o titular e a conta.
$titular = new Titular('Cliente Teste', '11111111111');
$conta = new ContaCorrente($titular);

// Realizando movimentações válidas.
try {
    $conta->depositar(1000);
    $conta->sacar(250);
    $conta->depositar(500);
    $conta->sacar(100);
} catch (DomainException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// Testando um saque com saldo insuficiente.
try {
    $conta->sacar(2000);
} catch (SaldoInsuficienteException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// Testando um depósito com valor negativo.
try {
    $conta->depositar(-50);
} catch (ValorInvalidoException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// Exibindo o relatório completo.
exibirExtrato($conta);