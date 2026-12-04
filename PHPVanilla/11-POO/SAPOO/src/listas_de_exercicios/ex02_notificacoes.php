<?php

declare(strict_types=1);

require_once __DIR__ . '/ContaCorrente.php';
require_once __DIR__ . '/NotificadorInterface.php';

// Implementação do notificador por e-mail.
class NotificadorEmail implements NotificadorInterface
{
    public function notificar(
        Titular $titular,
        string $mensagem
    ): bool {
        echo '[E-MAIL] ' . $titular->getNome();
        echo ': ' . $mensagem . PHP_EOL;

        return true;
    }
}

// Implementação do notificador por SMS.
class NotificadorSMS implements NotificadorInterface
{
    public function notificar(
        Titular $titular,
        string $mensagem
    ): bool {
        echo '[SMS] ' . $titular->getNome();
        echo ': ' . $mensagem . PHP_EOL;

        return true;
    }
}

// Implementação do notificador por WhatsApp.
class NotificadorWhatsApp implements NotificadorInterface
{
    public function notificar(
        Titular $titular,
        string $mensagem
    ): bool {
        echo '[WHATSAPP] ' . $titular->getNome();
        echo ': ' . $mensagem . PHP_EOL;

        return true;
    }
}

// ==================================================
// TESTES DO EXERCÍCIO 2
// ==================================================

// Criando o titular e sua conta.
$titular = new Titular('Cliente Teste', '11111111111');
$conta = new ContaCorrente($titular);

// Cadastrando os canais de notificação.
$conta->adicionarNotificador(new NotificadorEmail());
$conta->adicionarNotificador(new NotificadorSMS());
$conta->adicionarNotificador(new NotificadorWhatsApp());

try {
    echo '===== DEPÓSITO =====' . PHP_EOL;

    $conta->depositar(1000);

    echo PHP_EOL;
    echo '===== SAQUE =====' . PHP_EOL;

    $conta->sacar(250);

    echo PHP_EOL;
    echo '===== SALDO FINAL =====' . PHP_EOL;

    echo 'R$ ' . number_format(
        $conta->getSaldo(),
        2,
        ',',
        '.'
    ) . PHP_EOL;
} catch (DomainException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}

// Verificando se uma operação inválida não gera notificação.
echo PHP_EOL;
echo '===== TESTE DE SALDO INSUFICIENTE =====' . PHP_EOL;

try {
    $conta->sacar(2000);
} catch (SaldoInsuficienteException $erro) {
    echo $erro->getMessage() . PHP_EOL;
}