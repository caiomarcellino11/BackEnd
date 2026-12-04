<?php

declare(strict_types=1);

require_once __DIR__ . '/Titular.php';
require_once __DIR__ . '/Excecoes.php';
require_once __DIR__ . '/NotificadorInterface.php';
require_once __DIR__ . '/Transacao.php';

abstract class ContaBancaria
{
    private float $saldo = 0.0;
    private array $notificadores = [];
    protected array $historico = [];

    public function __construct(
        private readonly Titular $titular
    ) {
    }

    public function getTitular(): Titular
    {
        return $this->titular;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    // Bloqueia alterações externas de atributos inacessíveis.
    final public function __set(string $nome, mixed $valor): void
    {
        throw new Error(
            'Acesso indevido ao atributo: ' . $nome
        );
    }

    // Retorna o histórico de transações.
    public function getExtrato(): array
    {
        return $this->historico;
    }

    // Registra uma movimentação no histórico.
    protected function registrarTransacao(
        string $tipo,
        float $valor,
        bool $sucesso
    ): void {
        $dataHora = new DateTimeImmutable(
            'now',
            new DateTimeZone('America/Sao_Paulo')
        );

        $this->historico[] = new Transacao(
            $tipo,
            $valor,
            $dataHora,
            $sucesso
        );
    }

    // Cadastra um canal de notificação.
    public function adicionarNotificador(
        NotificadorInterface $notificador
    ): void {
        $this->notificadores[] = $notificador;
    }

    // Dispara notificações para os canais cadastrados.
    private function notificar(string $mensagem): void
    {
        foreach ($this->notificadores as $notificador) {
            try {
                if (!$notificador->notificar($this->titular, $mensagem)) {
                    error_log('Falha ao enviar notificação.');
                }
            } catch (Throwable $erro) {
                error_log('Erro na notificação: ' . $erro->getMessage());
            }
        }
    }

    // Formata os valores monetários.
    private function formatarValor(float $valor): string
    {
        return 'R$ ' . number_format($valor, 2, ',', '.');
    }

    // Valida a quantia informada.
    protected function validarValor(float $valor): void
    {
        if (!is_finite($valor) || $valor <= 0) {
            throw new ValorInvalidoException(
                'O valor deve ser positivo e finito.'
            );
        }
    }

    // Verifica se existe saldo suficiente.
    protected function validarSaldo(float $valor): void
    {
        if ($valor > $this->saldo) {
            throw new SaldoInsuficienteException(
                'Saldo insuficiente.'
            );
        }
    }

    // Adiciona um valor ao saldo.
    protected function creditar(float $valor): void
    {
        $this->validarValor($valor);
        $this->saldo += $valor;
    }

    // Realiza o débito e registra o resultado.
    protected function debitar(
        float $valor,
        string $operacao = 'Saque'
    ): void {
        try {
            $this->validarValor($valor);
            $this->validarSaldo($valor);
            $this->saldo -= $valor;
        } catch (DomainException $erro) {
            $this->registrarTransacao($operacao, $valor, false);
            throw $erro;
        }

        $this->registrarTransacao($operacao, $valor, true);

        $this->notificar(
            $operacao . ' realizado no valor de ' .
            $this->formatarValor($valor)
        );
    }

    // Realiza o depósito e registra o resultado.
    public function depositar(float $valor): void
    {
        try {
            $this->creditar($valor);
        } catch (DomainException $erro) {
            $this->registrarTransacao('Deposito', $valor, false);
            throw $erro;
        }

        $this->registrarTransacao('Deposito', $valor, true);

        $this->notificar(
            'Depósito realizado no valor de ' .
            $this->formatarValor($valor)
        );
    }

    // Impede transferências para a própria conta.
    private function validarDestino(ContaBancaria $destino): void
    {
        if ($destino === $this) {
            throw new OperacaoNaoPermitidaException(
                'Não é possível transferir para a própria conta.'
            );
        }
    }

    // Realiza transferências entre contas.
    public function transferir(
        ContaBancaria $destino,
        float $valor
    ): void {
        try {
            $this->validarDestino($destino);
            $this->validarValor($valor);
            $this->validarSaldo($valor);
            $destino->depositar($valor);
        } catch (DomainException $erro) {
            $this->registrarTransacao('Transferencia', $valor, false);
            throw $erro;
        }

        $this->debitar($valor, 'Transferencia');
    }

    // Obriga as subclasses a implementarem suas regras de saque.
    abstract public function sacar(float $valor): void;
}