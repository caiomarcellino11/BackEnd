<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Logger;
use App\Models\Produto;
use PDOException;

final class ProdutoController extends Controller
{
    // Lista os produtos de acordo com o filtro selecionado.
    public function listar(): void
    {
        $categoria = $this->obterCategoria();
        $produtos = $categoria === ''
            ? Produto::listarTodos()
            : Produto::buscarPorCategoria($categoria);

        $this->renderizar('produtos/listar', [
            'titulo' => 'Catálogo Geral de Insumos/Produtos',
            'produtos' => $produtos,
            'categorias' => Produto::listarCategorias(),
            'categoriaSelecionada' => $categoria,
            'csrfToken' => $this->obterCsrfToken(),
            'mensagem' => $this->obterMensagem()
        ]);
    }

    // Recupera a categoria informada pela URL.
    private function obterCategoria(): string
    {
        $categoria = $_GET['categoria'] ?? '';

        return is_string($categoria)
            ? trim($categoria)
            : '';
    }

    // Recupera e remove a mensagem temporária da sessão.
    private function obterMensagem(): string
    {
        $mensagem = $_SESSION['mensagem_produtos'] ?? '';

        unset($_SESSION['mensagem_produtos']);

        return (string) $mensagem;
    }

    // Retorna o catálogo de produtos no formato JSON.
    public function listarApi(): void
    {
        $produtos = Produto::listarTodos();

        $this->renderizarJson($produtos, 200);
    }

    // Exibe os detalhes de um produto.
    public function detalhar(int $id): void
    {
        $produto = Produto::buscarPorId($id);

        if ($produto === null) {
            http_response_code(404);
        }

        $this->renderizar('produtos/detalhar', [
            'titulo' => $produto === null
                ? 'Produto não encontrado'
                : 'Detalhes do Produto',
            'produto' => $produto
        ]);
    }

    // Apresenta o formulário de cadastro.
    public function formulario(): void
    {
        $this->renderizar('produtos/criar', [
            'titulo' => 'Cadastrar Novo Produto',
            'csrfToken' => $this->obterCsrfToken()
        ]);
    }

    // Recebe e valida os dados do formulário.
    public function salvar(): void
    {
        if (!$this->validarTokenRequisicao()) {
            $this->exibirErroCadastro('Falha CSRF.');
            return;
        }

        $dados = $this->obterDadosFormulario();

        if (!$this->validarDadosProduto($dados)) {
            $this->exibirErroCadastro('Preencha os campos corretamente.');
            return;
        }

        $this->cadastrarProduto($dados);
    }

    // Recupera os dados enviados pelo formulário.
    private function obterDadosFormulario(): array
    {
        $nome = $_POST['nome'] ?? '';
        $categoria = $_POST['categoria'] ?? '';

        return [
            'nome' => is_string($nome) ? trim($nome) : '',
            'categoria' => is_string($categoria) ? trim($categoria) : '',
            'preco' => filter_var(
                $_POST['preco'] ?? '',
                FILTER_VALIDATE_FLOAT
            ),
            'estoque' => filter_var(
                $_POST['estoque'] ?? '',
                FILTER_VALIDATE_INT
            )
        ];
    }

    // Verifica as regras de cadastro do produto.
    private function validarDadosProduto(array $dados): bool
    {
        return $dados['nome'] !== ''
            && $dados['categoria'] !== ''
            && $dados['preco'] !== false
            && is_finite((float) $dados['preco'])
            && $dados['preco'] > 0
            && $dados['estoque'] !== false
            && $dados['estoque'] >= 0;
    }

    // Persiste o produto e registra a operação.
    private function cadastrarProduto(array $dados): void
    {
        Produto::salvar(
            $dados['nome'],
            $dados['categoria'],
            (float) $dados['preco'],
            (int) $dados['estoque']
        );

        Logger::info('Novo insumo cadastrado no almoxarifado', [
            'nome' => $dados['nome'],
            'categoria' => $dados['categoria']
        ]);

        $this->redirecionar('/produtos');
    }

    // Exibe o formulário em caso de erro.
    private function exibirErroCadastro(string $mensagem): void
    {
        $this->renderizar('produtos/criar', [
            'titulo' => 'Novo Insumo',
            'erro' => $mensagem,
            'csrfToken' => $this->obterCsrfToken()
        ]);
    }

    // Valida o token CSRF recebido na requisição.
    private function validarTokenRequisicao(): bool
    {
        $token = $_POST['csrf_token'] ?? null;

        return is_string($token)
            && $this->validarCsrfToken($token);
    }

    // Valida o identificador enviado para exclusão.
    private function obterIdExclusao(): int
    {
        $id = filter_var(
            $_POST['id'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        return $id === false ? 0 : $id;
    }

    // Recebe a solicitação de exclusão.
    public function excluir(): void
    {
        if (!$this->validarTokenRequisicao()) {
            Logger::aviso('Tentativa de exclusão com CSRF inválido.');
            $this->responderErro('Token CSRF inválido.', 403);
            return;
        }

        $id = $this->obterIdExclusao();

        if ($id === 0) {
            $this->responderErro('Identificador inválido.', 400);
            return;
        }

        $this->excluirProduto($id);
    }

    // Executa a exclusão e trata erros do banco.
    private function excluirProduto(int $id): void
    {
        try {
            $excluido = Produto::excluir($id);
        } catch (PDOException $erro) {
            $this->tratarErroExclusao($erro, $id);
            return;
        }

        if (!$excluido) {
            $this->responderErro('Produto não encontrado.', 404);
            return;
        }

        $this->finalizarExclusao($id);
    }

    // Registra a exclusão e retorna ao catálogo.
    private function finalizarExclusao(int $id): void
    {
        Logger::info('Insumo excluído do almoxarifado', [
            'produto_id' => $id,
            'usuario_id' => $_SESSION['usuario_id'] ?? null
        ]);

        $_SESSION['mensagem_produtos'] =
            'Produto excluído com sucesso!';

        $this->redirecionar('/produtos');
    }

    // Trata violações de integridade do banco.
    private function tratarErroExclusao(
        PDOException $erro,
        int $id
    ): void {
        Logger::erro('Falha na exclusão de produto', [
            'produto_id' => $id,
            'codigo' => (string) $erro->getCode()
        ]);

        if (str_starts_with((string) $erro->getCode(), '23')) {
            $this->responderErro(
                'Exclusão impedida por vínculos com outros registros.',
                409
            );
            return;
        }

        $this->responderErro('Não foi possível excluir o produto.', 500);
    }

    // Retorna uma mensagem de erro com status HTTP.
    private function responderErro(
        string $mensagem,
        int $status
    ): void {
        http_response_code($status);

        header('Content-Type: text/plain; charset=utf-8');

        echo $mensagem;
    }
}