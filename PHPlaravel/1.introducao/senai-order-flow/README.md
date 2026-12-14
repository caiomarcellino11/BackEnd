# SENAI Order Flow

Sistema de gestão de pedidos industriais, catálogo de produtos
e entregas B2B, desenvolvido durante as aulas de Programação
Back-End do curso técnico de Desenvolvimento de Sistemas do SENAI.

O projeto foi desenvolvido ao longo das semanas 17, 18 e 19,
aplicando os conceitos estudados em Laravel e banco de dados.

## Tecnologias utilizadas

- PHP 8.5
- Laravel 13
- PostgreSQL
- Eloquent ORM
- Blade
- HTML e CSS
- Laravel Sanctum
- Composer
- Git e GitHub

## Funcionalidades

### Semana 17 — Eloquent ORM

- Listagem de clientes industriais.
- Consulta de perfis financeiros e limites de crédito.
- Listagem e detalhamento de pedidos.
- Relacionamentos 1:1, 1:N e N:N.
- Tabela pivô com quantidade e preço unitário.
- Eager Loading.
- Query Scopes.
- Indicadores de pedidos e faturamento.
- Filtros por status e paginação.

### Semana 18 — Validação e segurança

- Cadastro e edição de produtos industriais.
- Validação de dados com Form Requests.
- Regra personalizada para códigos SKU.
- Normalização automática do SKU.
- Proteção CSRF nos formulários.
- Upload e substituição de imagens.
- Mensagens de validação em português.

### Semana 19 — API RESTful

- Cadastro de entregas.
- Listagem paginada.
- Consulta individual.
- Atualização de entregas.
- Exclusão de entregas.
- Validação de requisições.
- Padronização das respostas JSON com API Resources.
- Relacionamento entre entregas, pedidos e clientes.

## Banco de dados

O projeto utiliza PostgreSQL e possui as seguintes
tabelas de negócio:

- clientes
- perfis_financeiros
- categorias
- produtos
- pedidos
- itens_pedido
- entregas

As migrations são responsáveis pela criação da estrutura,
enquanto o DatabaseSeeder disponibiliza os dados iniciais
para demonstração do sistema.

## Instalação

É necessário possuir PHP, Composer e PostgreSQL instalados.

Dentro da pasta do projeto, execute:

```bash
composer install
```

Crie o arquivo `.env` utilizando o `.env.example` como base.

No PowerShell:

```powershell
Copy-Item .env.example .env
```

Configure a conexão com o PostgreSQL:

```ini
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=senaitech
DB_USERNAME=postgres
DB_PASSWORD=
```

Crie o banco de dados no PostgreSQL e informe sua senha local
no arquivo `.env`.

Em uma instalação nova, execute:

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

O Seeder deve ser executado apenas uma vez no banco vazio.

A aplicação estará disponível em:

http://127.0.0.1:8000

## Rotas web

| Método | Rota | Descrição |
|---|---|---|
| GET | /pedidos | Listagem de pedidos |
| GET | /pedidos/{numero} | Detalhamento do pedido |
| GET | /clientes | Listagem de clientes |
| GET | /produtos | Catálogo de produtos |
| GET | /produtos/create | Formulário de cadastro |
| POST | /produtos | Cadastro de produto |
| GET | /produtos/{produto}/edit | Formulário de edição |
| PUT/PATCH | /produtos/{produto} | Atualização de produto |

## API de entregas

| Método | Endpoint | Operação | Status esperado |
|---|---|---|---|
| GET | /api/entregas | Listar entregas | 200 |
| POST | /api/entregas | Cadastrar entrega | 201 |
| GET | /api/entregas/{entrega} | Consultar entrega | 200 |
| PUT/PATCH | /api/entregas/{entrega} | Atualizar entrega | 200 |
| DELETE | /api/entregas/{entrega} | Excluir entrega | 204 |

Para testar a API, utilize o Thunder Client, Postman
ou Insomnia com os seguintes cabeçalhos:

```http
Accept: application/json
Content-Type: application/json
```

A API foi desenvolvida para uso acadêmico em ambiente local.
A autenticação das rotas não faz parte do escopo desta atividade.

## Testes

Para executar os testes automatizados existentes:

```bash
php artisan test
```

Resultado da última execução:

- 2 testes aprovados.
- 3 asserções aprovadas.

Os testes funcionais completos da API ainda precisam ser
homologados.

## Desenvolvimento

Durante o desenvolvimento deste projeto, pratiquei a
organização de aplicações Laravel, modelagem de banco de
dados relacional, validação de requisições, construção de
interfaces Blade e desenvolvimento de APIs RESTful.

O objetivo foi aplicar os conteúdos das aulas em uma
aplicação integrada, mantendo o código organizado,
tipado e com comentários em português.

## Autor

Desenvolvido por Caio Martins.

Curso Técnico em Desenvolvimento de Sistemas — SENAI.

[GitHub](https://github.com/caiomarcellino11)