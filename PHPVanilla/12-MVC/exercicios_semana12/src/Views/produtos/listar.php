<?php

declare(strict_types=1);

// Verifica as permissões operacionais do usuário.
$perfilOperacional = in_array(
    $_SESSION['usuario_perfil'] ?? '',
    ['almoxarife', 'admin'],
    true
);

?>

<div class="card">

    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
    ">

        <h2>
            <?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?>
        </h2>

        <?php if ($perfilOperacional): ?>

            <a href="/produtos/novo" class="btn">
                + Novo Insumo
            </a>

        <?php endif; ?>

    </div>

    <?php if (!empty($mensagem)): ?>

        <div style="
            padding:15px;
            margin:15px 0;
            background:#166534;
            color:#dcfce7;
            border-radius:6px;
        ">
            <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php endif; ?>

    <!-- Formulário de filtro por categoria. -->
    <form
        action="/produtos"
        method="GET"
        style="
            display:flex;
            gap:12px;
            align-items:flex-end;
            flex-wrap:wrap;
            margin:20px 0;
            padding:15px;
            background:#0f172a;
            border:1px solid #334155;
            border-radius:6px;
        "
    >

        <div style="flex:1; min-width:200px;">

            <label for="categoria">
                Filtrar por categoria
            </label>

            <select name="categoria" id="categoria">

                <option value="">
                    Todas as categorias
                </option>

                <?php if (
                    $categoriaSelecionada !== ''
                    && !in_array($categoriaSelecionada, $categorias, true)
                ): ?>

                    <option
                        value="<?= htmlspecialchars(
                            $categoriaSelecionada,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        selected
                    >
                        <?= htmlspecialchars(
                            $categoriaSelecionada,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </option>

                <?php endif; ?>

                <?php foreach ($categorias as $categoria): ?>

                    <option
                        value="<?= htmlspecialchars(
                            (string) $categoria,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        <?= $categoriaSelecionada === $categoria
                            ? 'selected'
                            : '' ?>
                    >

                        <?= htmlspecialchars(
                            (string) $categoria,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <button type="submit" class="btn">
            Filtrar
        </button>

        <a
            href="/produtos"
            class="btn"
            style="background:#475569;"
        >
            Limpar filtro
        </a>

    </form>

    <!-- Informações sobre o resultado da pesquisa. -->
    <div style="
        display:flex;
        justify-content:space-between;
        color:#94a3b8;
        font-size:0.85rem;
        flex-wrap:wrap;
        gap:10px;
    ">

        <span>

            Produtos encontrados:

            <strong style="color:#38bdf8;">
                <?= htmlspecialchars(
                    (string) count($produtos),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </strong>

        </span>

        <?php if ($categoriaSelecionada !== ''): ?>

            <span>

                Categoria selecionada:

                <strong style="color:#38bdf8;">
                    <?= htmlspecialchars(
                        $categoriaSelecionada,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </strong>

            </span>

        <?php endif; ?>

    </div>

    <!-- Tabela de produtos encontrados. -->
    <div style="overflow-x:auto;">

        <table>

            <thead>

                <tr>
                    <th>Cód</th>
                    <th>Nome do Insumo</th>
                    <th>Categoria</th>
                    <th>Preço Unitário</th>
                    <th>Estoque</th>
                    <th style="text-align:right;">Ações</th>
                </tr>

            </thead>

            <tbody>

                <?php if (empty($produtos)): ?>

                    <tr>
                        <td
                            colspan="6"
                            style="text-align:center; color:#94a3b8;"
                        >
                            Nenhum insumo encontrado para esta pesquisa.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($produtos as $p): ?>

                        <?php

                        $id = htmlspecialchars(
                            (string) $p['id'],
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        ?>

                        <tr>

                            <td>
                                #<?= $id ?>
                            </td>

                            <td>

                                <strong>
                                    <?= htmlspecialchars(
                                        $p['nome'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </strong>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    $p['categoria'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </td>

                            <td>

                                R$ <?= htmlspecialchars(
                                    number_format(
                                        (float) $p['preco'],
                                        2,
                                        ',',
                                        '.'
                                    ),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </td>

                            <td>

                                <span style="
                                    color: <?= (int) $p['estoque'] < 10
                                        ? '#f87171'
                                        : '#4ade80' ?>;
                                    font-weight:bold;
                                ">

                                    <?= htmlspecialchars(
                                        (string) $p['estoque'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?> un

                                </span>

                            </td>

                            <td style="text-align:right;">

                                <a
                                    href="/produtos/detalhe/<?= $id ?>"
                                    class="btn"
                                    style="font-size:0.78rem;"
                                >
                                    Detalhes
                                </a>

                                <?php if ($perfilOperacional): ?>

                                    <a
                                        href="/movimentacoes/novo?produto_id=<?= $id ?>"
                                        class="btn"
                                        style="
                                            background:#059669;
                                            font-size:0.78rem;
                                        "
                                    >
                                        Movimentar
                                    </a>

                                    <form
                                        action="/produtos/excluir"
                                        method="POST"
                                        style="display:inline-block;"
                                        onsubmit="return confirm('Deseja realmente excluir este produto?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $id ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars(
                                                $csrfToken,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                            style="font-size:0.78rem;"
                                        >
                                            Excluir
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>