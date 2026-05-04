# Checklist — Testes manuais Sprint 1

**Projeto:** Paróquia Online  
**Data do teste:** [DD/MM/AAAA]  
**Testador:** [nome]  
**Ambiente:** [ex.: Windows 10, PHP 8.x, SQLite, branch `main`, commit `abc1234`]

**Legenda:** OK | FALHA | N/A — em caso de **FALHA**, descrever brevemente na coluna “Notas”.

---

## Preparação

| # | Passo | Resultado | Notas |
|---|--------|-----------|-------|
| P1 | `composer install` concluído sem erros | | |
| P2 | `.env` configurado; `php artisan key:generate` se necessário | | |
| P3 | `php artisan migrate --seed` executado com sucesso | | |
| P4 | `npm run build` executado (para estilos Breeze/Vite) | | |
| P5 | `php artisan serve` e acesso a `http://127.0.0.1:8000` | | |

---

## US1 — Horários das missas (membro da comunidade)

**Critérios de aceite:** horários atualizados (BD); datas corretas; acessível pelo **menu**.

| # | Caso de teste | Resultado | Notas |
|---|---------------|-----------|-------|
| M1 | No menu público existe entrada **“Horários das missas”** (ou equivalente) que leva a `/missas` | | |
| M2 | A página lista as missas vindas da **base de dados** (após seed, há linhas; após limpar tabela, lista vazia ou mensagem adequada) | | |
| M3 | As datas/horas aparecem de forma **legível** e coerente com o fuso **America/Sao_Paulo** (verificar pelo menos um horário conhecido) | | |
| M4 | Ordenação: missas aparecem por ordem **cronológica** de `starts_at` | | |

---

## US2 — Eventos e festas (visitante)

**Critérios de aceite:** listar eventos; mostrar **data** e **descrição**; exibir corretamente no ecrã.

| # | Caso de teste | Resultado | Notas |
|---|---------------|-----------|-------|
| E1 | No menu público existe **“Eventos e festas”** → `/eventos` | | |
| E2 | Cada evento mostra **título**, **data/hora de início** e **descrição** | | |
| E3 | Layout **legível** em largura de telemóvel (redimensionar janela ou DevTools) | | |
| E4 | Se existir `ends_at`, o intervalo ou hora final é **visível** de forma clara | | |

---

## US3 — Cadastro (utilizador)

**Critérios de aceite:** cadastro com **nome**, **email** e **senha**; **confirmação** de cadastro.

| # | Caso de teste | Resultado | Notas |
|---|---------------|-----------|-------|
| C1 | Aceder a **Cadastrar** (`/register`); formulário com nome, e-mail, palavra-passe e **confirmação** de palavra-passe | | |
| C2 | Submissão com dados **válidos** cria utilizador e **redireciona para o login** com mensagem de sucesso (confirmação explícita) | | |
| C3 | E-mail **duplicado** é rejeitido com mensagem de validação clara | | |
| C4 | Palavras-passe **não coincidentes** são rejeitadas | | |
| C5 | Campos **obrigatórios** em falta são rejeitados | | |

---

## US4 — Login (utilizador)

**Critérios de aceite:** login com **email** e **senha**; **redirecionamento** após login.

| # | Caso de teste | Resultado | Notas |
|---|---------------|-----------|-------|
| L1 | Aceder a **Entrar** (`/login`); formulário com e-mail e palavra-passe | | |
| L2 | Credenciais **incorretas** mostram erro (não autentica) | | |
| L3 | Credenciais do utilizador de demo (`demo@paroquia.exemplo` / `password`, após seed) **autenticam** | | |
| L4 | Após login com sucesso, há **redirecionamento** para a área autenticada (ex.: dashboard / “Área da conta”) | | |
| L5 | **Sair** termina a sessão; páginas protegidas deixam de ser acessíveis sem novo login | | |

---

## Navegação global e regressão rápida

| # | Caso de teste | Resultado | Notas |
|---|---------------|-----------|-------|
| N1 | **Início** (`/`) carrega com texto institucional e ligações para missas/eventos | | |
| N2 | Com sessão iniciada, o menu do **site público** mostra opção para área da conta e **Sair** | | |
| N3 | No layout **autenticado** (Breeze), existem atalhos para **Início**, **Missas**, **Eventos** (se implementado na sprint) | | |
| N4 | `php artisan test` — **todos os testes passam** no mesmo ambiente | | |

---

## Assinatura (opcional)

Testes concluídos por: ________________________  

Data: ________________________
