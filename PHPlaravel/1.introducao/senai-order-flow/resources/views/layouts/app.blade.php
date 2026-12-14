<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'SENAI Order Flow')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #f8fafc;
            margin: 0;
        }

        header {
            background: #1e293b;
            padding: 18px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #334155;
        }

        header h1 {
            font-size: 20px;
            color: #38bdf8;
            margin: 0;
        }

        nav a {
            color: #94a3b8;
            text-decoration: none;
            margin-left: 18px;
            font-weight: bold;
        }

        nav a:hover,
        nav a.ativo {
            color: #38bdf8;
        }

        .container {
            max-width: 1150px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: #1e293b;
            border-radius: 8px;
            padding: 25px;
            border: 1px solid #334155;
        }

        .grid-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin: 20px 0;
        }

        .kpi {
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 18px;
            text-align: center;
        }

        .kpi span {
            color: #94a3b8;
            font-size: 14px;
        }

        .kpi strong {
            display: block;
            font-size: 26px;
            margin-top: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #334155;
        }

        th {
            background: #0f172a;
            color: #94a3b8;
        }

        .btn {
            display: inline-block;
            background: #0284c7;
            color: white;
            padding: 8px 14px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #0369a1;
        }

        .filtros {
            display: flex;
            gap: 8px;
            margin: 20px 0;
        }

        .pagination {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            align-items: center;
        }

        h2 {
            color: #38bdf8;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            font-size: 13px;
            margin-top: 40px;
        }

        /* Estilização dos formulários. */

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            background: #0f172a;
            color: #f8fafc;
            border: 1px solid #334155;
            border-radius: 5px;
            font-size: 14px;
        }

        /* Mensagens de validação e feedback. */

        .erro {
            color: #f87171;
            font-size: 13px;
            margin: 5px 0;
        }

        .alerta-sucesso {
            background: #166534;
            color: #bbf7d0;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alerta-erro {
            background: #991b1b;
            color: #fecaca;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        /* Imagens do catálogo de produtos. */

        .imagem-produto {
            width: 65px;
            height: 65px;
            object-fit: contain;
            background: #0f172a;
            border-radius: 5px;
        }

        /* Adaptação para dispositivos com telas menores. */

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            nav {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 12px;
            }

            nav a {
                margin-left: 0;
            }

            .container {
                padding: 0 12px;
            }

            .card {
                padding: 15px;
                overflow-x: auto;
            }

            .filtros {
                flex-wrap: wrap;
            }

            .grid-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <header>
        <h1>SENAI Order Flow</h1>

        <nav>
            <a href="{{ route('pedidos.index') }}"
               class="{{ request()->routeIs('pedidos.*') ? 'ativo' : '' }}">
                Pedidos e Cotações
            </a>

            <a href="{{ route('clientes.index') }}"
               class="{{ request()->routeIs('clientes.*') ? 'ativo' : '' }}">
                Clientes e Crédito
            </a>

            <a href="{{ route('produtos.index') }}"
               class="{{ request()->routeIs('produtos.*') ? 'ativo' : '' }}">
                Produtos
            </a>
        </nav>
    </header>

    <main class="container">
        @yield('conteudo')
    </main>

    <footer>
        SENAI-SP | Desenvolvimento de Sistemas | Order Flow B2B
    </footer>

    @stack('scripts')
</body>

</html>