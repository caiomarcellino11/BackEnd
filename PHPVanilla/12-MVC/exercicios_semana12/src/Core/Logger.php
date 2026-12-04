<?php

declare(strict_types=1);

namespace App\Core;

final class Logger
{
    // Grava uma linha no arquivo de log indicado.
    private static function escrever(
        string $arquivo,
        string $linha
    ): void {
        $diretorio = dirname(__DIR__, 2) . '/logs';

        if (!is_dir($diretorio)) {
            if (!@mkdir($diretorio, 0755, true) && !is_dir($diretorio)) {
                error_log('Não foi possível criar a pasta de logs.');
                return;
            }
        }

        $resultado = @file_put_contents(
            $diretorio . '/' . $arquivo,
            $linha . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        if ($resultado === false) {
            error_log('Não foi possível gravar o arquivo de log.');
        }
    }

    // Registra eventos de auditoria da aplicação.
    private static function gravar(
        string $nivel,
        string $mensagem,
        array $contexto
    ): void {
        $dataHora = date('Y-m-d H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'CLI';

        $detalhe = empty($contexto)
            ? ''
            : ' ' . json_encode($contexto, JSON_UNESCAPED_UNICODE);

        $linha = sprintf(
            '[%s] [%s] [IP: %s] %s%s',
            $dataHora,
            $nivel,
            $ip,
            $mensagem,
            $detalhe
        );

        self::escrever('app.log', $linha);
    }

    // Registra informações gerais.
    public static function info(
        string $mensagem,
        array $contexto = []
    ): void {
        self::gravar('INFO', $mensagem, $contexto);
    }

    // Registra avisos de segurança e regras de negócio.
    public static function aviso(
        string $mensagem,
        array $contexto = []
    ): void {
        self::gravar('AVISO', $mensagem, $contexto);
    }

    // Registra erros da aplicação.
    public static function erro(
        string $mensagem,
        array $contexto = []
    ): void {
        self::gravar('ERRO', $mensagem, $contexto);
    }

    // Registra os dados da requisição HTTP.
    public static function acesso(
        string $metodo,
        string $uri
    ): void {
        $registro = [
            'data_hora' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'CLI',
            'metodo' => strtoupper($metodo),
            'uri' => $uri
        ];

        $linha = json_encode(
            $registro,
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_INVALID_UTF8_SUBSTITUTE
        );

        if ($linha !== false) {
            self::escrever('acessos.log', $linha);
        }
    }
}