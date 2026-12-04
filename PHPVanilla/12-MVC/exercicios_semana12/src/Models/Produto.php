<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\ConexaoBanco;
use PDO;

final class Produto
{
    // Obtém a conexão com o banco de dados.
    private static function pdo(): PDO
    {
        $cfg = dirname(__DIR__, 2) . '/config/database.ini';

        return ConexaoBanco::obterConexao($cfg);
    }

    // Retorna todos os produtos cadastrados.
    public static function listarTodos(): array
    {
        $sql = 'SELECT id, nome, categoria, preco, estoque,
                       cadastrado_em
                FROM produtos
                ORDER BY nome ASC';

        $stmt = self::pdo()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Retorna os produtos da categoria selecionada.
    public static function buscarPorCategoria(
        string $categoria
    ): array {
        $sql = 'SELECT id, nome, categoria, preco, estoque,
                       cadastrado_em
                FROM produtos
                WHERE categoria = :categoria
                ORDER BY nome ASC';

        $stmt = self::pdo()->prepare($sql);
        $stmt->bindValue(':categoria', $categoria, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Retorna as categorias existentes sem duplicações.
    public static function listarCategorias(): array
    {
        $sql = 'SELECT DISTINCT categoria
                FROM produtos
                WHERE categoria IS NOT NULL
                ORDER BY categoria ASC';

        $stmt = self::pdo()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Localiza um produto pelo identificador.
    public static function buscarPorId(int $id): ?array
    {
        $sql = 'SELECT id, nome, categoria, preco, estoque
                FROM produtos
                WHERE id = :id
                LIMIT 1';

        $stmt = self::pdo()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $produto = $stmt->fetch();

        return $produto ?: null;
    }

    // Cadastra um novo produto.
    public static function salvar(
        string $nome,
        string $cat,
        float $preco,
        int $est
    ): bool {
        $sql = 'INSERT INTO produtos
                (nome, categoria, preco, estoque)
                VALUES (:nome, :cat, :preco, :est)';

        $stmt = self::pdo()->prepare($sql);

        return $stmt->execute([
            ':nome' => trim($nome),
            ':cat' => trim($cat),
            ':preco' => $preco,
            ':est' => $est
        ]);
    }

    // Exclui um produto pelo identificador.
    public static function excluir(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $sql = 'DELETE FROM produtos WHERE id = :id';

        $stmt = self::pdo()->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    // Retorna a quantidade total de itens em estoque.
    public static function totalEstoque(): int
    {
        $sql = 'SELECT COALESCE(SUM(estoque), 0)
                FROM produtos';

        $stmt = self::pdo()->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    // Retorna a quantidade de produtos cadastrados.
    public static function totalInsumos(): int
    {
        $sql = 'SELECT COUNT(id) FROM produtos';

        $stmt = self::pdo()->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}