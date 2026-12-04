<?php

declare(strict_types=1);

namespace App\Core;

final class Roteador
{
    private array $rotas = [];
    private array $middlewares = [];

    // Cadastra um middleware global.
    public function adicionarMiddleware(callable $middleware): void
    {
        $this->middlewares[] = $middleware;
    }

    // Executa os middlewares antes do despacho.
    private function executarMiddlewares(
        string $metodo,
        string $uri
    ): void {
        foreach ($this->middlewares as $middleware) {
            $middleware($metodo, $uri);
        }
    }

    // Registra rotas estáticas e dinâmicas.
    public function registrar(
        string $metodo,
        string $uri,
        array $acao,
        array $guards = []
    ): void {
        $uri = '/' . trim($uri, '/');

        $this->rotas[strtoupper($metodo)][$uri] = [
            'acao' => $acao,
            'guards' => $guards,
            'padrao' => $this->compilarRota($uri)
        ];
    }

    // Transforma parâmetros dinâmicos em expressões regulares.
    private function compilarRota(string $uri): ?string
    {
        if (!str_contains($uri, '{')) {
            return null;
        }

        $segmentos = explode('/', trim($uri, '/'));

        $partes = array_map(
            static fn (string $segmento): string =>
                preg_match('/^\{[a-zA-Z_][a-zA-Z0-9_]*\}$/D', $segmento)
                    ? '([1-9][0-9]*)'
                    : preg_quote($segmento, '~'),
            $segmentos
        );

        return '~^/' . implode('/', $partes) . '$~D';
    }

    // Extrai e valida os parâmetros numéricos.
    private function extrairParametros(
        string $padrao,
        string $uri
    ): ?array {
        if (preg_match($padrao, $uri, $resultado) !== 1) {
            return null;
        }

        array_shift($resultado);

        $parametros = array_map(
            static fn (string $valor) =>
                filter_var($valor, FILTER_VALIDATE_INT),
            $resultado
        );

        return in_array(false, $parametros, true) ? null : $parametros;
    }

    // Recebe a requisição e executa os middlewares.
    public function despachar(string $metodo, string $uri): void
    {
        $metodo = strtoupper($metodo);

        $this->executarMiddlewares($metodo, $uri);

        $caminho = '/' . trim((string) parse_url($uri, PHP_URL_PATH), '/');

        $this->localizarRota($metodo, $caminho);
    }

    // Localiza primeiro as rotas estáticas.
    private function localizarRota(
        string $metodo,
        string $caminho
    ): void {
        $rotas = $this->rotas[$metodo] ?? [];
        $registro = $rotas[$caminho] ?? null;

        if ($registro !== null && $registro['padrao'] === null) {
            $this->executarRota($registro);
            return;
        }

        if ($this->despacharDinamica($rotas, $caminho)) {
            return;
        }

        $this->responderNaoEncontrado();
    }

    // Procura uma rota com parâmetros dinâmicos.
    private function despacharDinamica(
        array $rotas,
        string $uri
    ): bool {
        foreach ($rotas as $registro) {
            if ($registro['padrao'] === null) {
                continue;
            }

            $parametros = $this->extrairParametros(
                $registro['padrao'],
                $uri
            );

            if ($parametros !== null) {
                $this->executarRota($registro, $parametros);
                return true;
            }
        }

        return false;
    }

    // Executa os Guards e encaminha a requisição.
    private function executarRota(
        array $registro,
        array $parametros = []
    ): void {
        $this->executarGuards($registro['guards']);

        [$classeController, $nomeMetodo] = $registro['acao'];

        $controller = new $classeController();

        $controller->$nomeMetodo(...$parametros);
    }

    // Executa os Guards de segurança.
    private function executarGuards(array $guards): void
    {
        foreach ($guards as $guard) {
            [$classeGuard, $argumentos] = $guard;

            $classeGuard::proteger($argumentos ?? []);
        }
    }

    // Retorna uma resposta HTTP 404.
    private function responderNaoEncontrado(): void
    {
        http_response_code(404);

        echo '<h1 style="text-align:center;">404 — Rota não encontrada</h1>';
        echo '<p style="text-align:center;">';
        echo '<a href="/">Voltar para o início</a>';
        echo '</p>';
    }
}