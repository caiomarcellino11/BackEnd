<?php

declare(strict_types=1);

require_once __DIR__ . '/ContaBancaria.php';
require_once __DIR__ . '/ContaCorrente.php';

// Executa uma tentativa de violação.
function testarViolacao(
    string $descricao,
    callable $acao,
    string $excecaoEsperada
): bool {
    try {
        $acao();

        echo "[FALHOU] $descricao" . PHP_EOL;

        return false;
    } catch (Throwable $erro) {
        $bloqueado = $erro instanceof $excecaoEsperada;
        $status = $bloqueado ? 'BLOQUEADO' : 'FALHOU';

        echo "[$status] $descricao" . PHP_EOL;
        echo get_class($erro) . ': ';
        echo $erro->getMessage() . PHP_EOL;

        return $bloqueado;
    }
}

// Criando os titulares.
$titular = new Titular('Cliente Teste', '11111111111');
$outroTitular = new Titular('Outro Cliente', '22222222222');

// Criando a conta e definindo o saldo inicial.
$conta = new ContaCorrente($titular);
$conta->depositar(1000);

echo '========================================' . PHP_EOL;
echo '     AUDITORIA DE ENCAPSULAMENTO' . PHP_EOL;
echo '========================================' . PHP_EOL;

$testes = [];

// Teste 1: alteração direta do saldo.
$testes[] = testarViolacao(
    'Alterar diretamente o saldo',
    fn () => $conta->saldo = 999999.0,
    Error::class
);

echo PHP_EOL;

// Teste 2: alteração direta do titular.
$testes[] = testarViolacao(
    'Alterar diretamente o titular',
    fn () => $conta->titular = $outroTitular,
    Error::class
);

echo PHP_EOL;

// Teste 3: alteração direta do CPF.
$testes[] = testarViolacao(
    'Alterar diretamente o CPF',
    fn () => $titular->cpf = '22222222222',
    Error::class
);

echo PHP_EOL;

// Teste 4: instanciação da classe abstrata.
$testes[] = testarViolacao(
    'Instanciar a classe abstrata ContaBancaria',
    fn () => new ContaBancaria($titular),
    Error::class
);

echo PHP_EOL;

// Teste 5: depósito com valor negativo.
$testes[] = testarViolacao(
    'Depositar um valor negativo',
    fn () => $conta->depositar(-500),
    ValorInvalidoException::class
);

echo PHP_EOL;

// Teste 6: saque com saldo insuficiente.
$testes[] = testarViolacao(
    'Sacar um valor acima do saldo',
    fn () => $conta->sacar(2000),
    SaldoInsuficienteException::class
);

// Calculando os resultados da auditoria.
$total = count($testes);
$bloqueados = count(array_filter($testes));
$falhas = $total - $bloqueados;
$percentual = ($bloqueados / $total) * 100;

// Verificando a integridade dos dados originais.
$integridadePreservada =
    $conta->getSaldo() === 1000.0
    && $conta->getTitular() === $titular
    && $titular->getCpf() === '11111111111';

// Exibindo o relatório final.
echo PHP_EOL;
echo '========================================' . PHP_EOL;
echo '          RELATORIO FINAL' . PHP_EOL;
echo '========================================' . PHP_EOL;

echo "Total de testes: $total" . PHP_EOL;
echo "Violacoes bloqueadas: $bloqueados" . PHP_EOL;
echo "Falhas de protecao: $falhas" . PHP_EOL;

echo 'Percentual de bloqueio: ';
echo number_format($percentual, 2, ',', '.') . '%' . PHP_EOL;

echo 'Saldo preservado: R$ ';
echo number_format($conta->getSaldo(), 2, ',', '.') . PHP_EOL;

echo 'Integridade dos dados: ';
echo $integridadePreservada
    ? 'PRESERVADA' . PHP_EOL
    : 'COMPROMETIDA' . PHP_EOL;

// Define o resultado final da auditoria.
if ($falhas === 0 && $integridadePreservada) {
    echo 'RESULTADO: AUDITORIA APROVADA!' . PHP_EOL;
    exit(0);
}

echo 'RESULTADO: AUDITORIA REPROVADA!' . PHP_EOL;
exit(1);