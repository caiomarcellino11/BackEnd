<?php

declare(strict_types=1);

?>

<div class="card">

    <?php if ($produto === null): ?>

        <h2 style="color:#f87171;">
            404 — Produto não encontrado
        </h2>

        <p>O insumo solicitado não existe no catálogo.</p>

        <a href="/produtos" class="btn">
            Voltar ao catálogo
        </a>

    <?php else: ?>

        <h2>Detalhes do Produto</h2>

        <table>

            <tbody>

                <tr>
                    <th>Identificador</th>
                    <td>
                        #<?= htmlspecialchars(
                            (string) $produto['id'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                </tr>

                <tr>
                    <th>Nome do Insumo</th>
                    <td>
                        <?= htmlspecialchars(
                            $produto['nome'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                </tr>

                <tr>
                    <th>Categoria</th>
                    <td>
                        <?= htmlspecialchars(
                            $produto['categoria'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                </tr>

                <tr>
                    <th>Preço Unitário</th>
                    <td>
                        R$ <?= htmlspecialchars(
                            number_format((float) $produto['preco'], 2, ',', '.'),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                </tr>

                <tr>
                    <th>Estoque Atual</th>
                    <td>
                        <?= htmlspecialchars(
                            (string) $produto['estoque'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?> unidades
                    </td>
                </tr>

            </tbody>

        </table>

        <div style="margin-top:20px;">

            <a href="/produtos" class="btn">
                Voltar ao catálogo
            </a>

            <?php if (in_array($_SESSION['usuario_perfil'] ?? '', ['almoxarife', 'admin'], true)): ?>

                <a
                    href="/movimentacoes/novo?produto_id=<?= htmlspecialchars((string) $produto['id'], ENT_QUOTES, 'UTF-8') ?>"
                    class="btn"
                    style="background:#059669;"
                >
                    Movimentar estoque
                </a>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</div>