# Paróquia Online

Sistema web para a **Paróquia Nossa Senhora da Glória** (Igreja Católica Ucraniana): horários de missas, eventos e festas, cadastro e login.

## Entrega Sprint 1 (documentação)

- [Relatório da Sprint 1 (modelo)](docs/relatorio-sprint-1.md) — preencher métricas, desafios e links (repositório, vídeo).
- [Checklist de testes manuais](docs/checklist-testes-manuais-sprint-1.md) — critérios de aceite por user story.

## Requisitos

- PHP 8.3+
- Composer
- Node.js 20+ (para compilar assets do Breeze / Vite)
- SQLite (padrão em desenvolvimento) ou MySQL

## Instalação

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Abra `http://127.0.0.1:8000`.

## Conta de demonstração (após `migrate --seed`)

| Campo   | Valor                 |
|---------|-----------------------|
| E-mail  | `demo@paroquia.exemplo` |
| Palavra-passe | `password`      |

## MySQL (produção ou local)

No `.env`, defina por exemplo:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=paroquia_online
DB_USERNAME=root
DB_PASSWORD=
```

Remova ou comente `DB_DATABASE` do ficheiro SQLite se deixar de usar SQLite.

## Testes

Após `npm run build` (necessário para o manifest do Vite nas vistas com `@vite`):

```bash
php artisan test
```

## Sprint 1 (entregue)

- Menu público (Bootstrap): Início, Horários das missas, Eventos e festas, Entrar, Cadastrar (e Sair quando autenticado).
- Listagem de missas e eventos a partir da base de dados (timezone `America/Sao_Paulo`, locale `pt_BR`).
- Registo com nome, e-mail e palavra-passe; após registo, redirecionamento para o login com mensagem de confirmação.
- Login com e-mail e palavra-passe; redirecionamento para o painel (Breeze) após autenticação.

Licença: MIT (Laravel e este projeto).
