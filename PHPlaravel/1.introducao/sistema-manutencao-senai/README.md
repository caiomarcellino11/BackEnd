# Sistema de Manutenção SENAI - Estudo do View Blade

## Criação do Projeto usando composer

```bash
composer create-project laravel/laravel sistema-manutencao-senai
```

## Configurar `.env`

inserir as informações da base dados e a chave de criptografia caso necessário

```ini
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=manutencao_senaitb1
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

>[!OBS]
> Criar o banco de dados `CREATE DATABASE manutencao_senai`

## Camada de Modelos de Domínio(`app/Models`)
Os Models são responsáveis por encapsular as regras de negócio da aplicação, métodos de consulta e consistência dos dados.

```mermaid
erDiagram

  Equipamento {
        bigint id PK
        string tag UK
        string nome
        string setor
        string criticidade
        string status
        datetime created_at
    }

    OrdensServico {
        bigint id PK
        string codigo UK
        string titulo
        bigint equipamento_id FK
        string tipo
        string prioridade
        string status
        string tecnico
        datetime data_abertura
        datetime prazo_limite
        datetime created_at
        datetime updated_at
    } 

    Equipameto  ||--o{ OrdenServico : "possui"

```

Comando no Artisan
`php artisan make:model Equipamento -m`
`php artisan make:model OrdenServico -m`

## Criação da Camada de Controllers (`app/http/Controllers`)

São métodos que aplicam a injeção de dependências e organizam a lógica antes de invocar a view correspondente

`php artisan make:controller DashboardController --resource`
`php artisan make:controller EquipamentoController --resource`
`php artisan make:controller OrdemServicoController --resource`
