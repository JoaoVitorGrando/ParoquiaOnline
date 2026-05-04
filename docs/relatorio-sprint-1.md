# Relatório da Sprint 1 — Paróquia Online

**Documento:** entrega académica — Desenvolvimento Sprint 1  
**Versão:** 1.0  
**Data:** [DD/MM/AAAA]  
**Projeto:** Paróquia Online — Sistema web de informações (Paróquia Nossa Senhora da Glória)

**Equipa (preencher):**

| Papel            | Nome |
|------------------|------|
| Product Owner    | Luis Gustavo Romanichen Domingues |
| Scrum Master     | João Vitor Grando |
| Desenvolvimento  | José Afonso Machado da Cruz; Gustavo Ferreira dos Santos |

---

## 1. Sumário executivo

### 1.1 O que foi planeado

Breve descrição das **User Stories** e objetivos acordados para a Sprint 1 (exemplo):

| ID | User story (resumo) | Objetivo |
|----|---------------------|----------|
| US1 | Membro visualiza **horários das missas** | Organizar participação nas celebrações |
| US2 | Visitante visualiza **eventos e festas** | Acompanhar e participar nas atividades |
| US3 | Utilizador **cadastra-se** no sistema | Aceder a funcionalidades futuras |
| US4 | Utilizador faz **login** | Aceder à conta |

### 1.2 O que foi entregue

Lista das **funcionalidades concluídas** e demonstráveis (ajustar se necessário):

- [ ] Site público com **menu**: Início, Horários das missas, Eventos e festas, Entrar, Cadastrar (e Sair / área da conta quando autenticado).
- [ ] Página de **horários das missas** com dados persistidos na base de dados, ordenação por data/hora e formatação em português (timezone configurado).
- [ ] Página de **eventos e festas** com lista de eventos, **data** e **descrição**, apresentação responsiva (Bootstrap no site público).
- [ ] **Registo** com nome, e-mail, palavra-passe e confirmação de palavra-passe; após registo, **confirmação** ao utilizador (mensagem na página de login) e redirecionamento para login.
- [ ] **Login** com e-mail e palavra-passe; **redirecionamento** após autenticação para a área da conta (dashboard Breeze).
- [ ] **Testes automatizados** (`php artisan test`) a passar; evidência anexa ou referência ao repositório/commit.
- [ ] **Instruções de execução** no `README.md` do repositório.

### 1.3 O que não foi entregue e porquê

| Item / história | Motivo (impedimento, scope, estimativa, decisão de produto) |
|-----------------|------------------------------------------------------------|
| [Ex.: painel do organizador] | [Ex.: fora do âmbito da Sprint 1; previsto para Sprint 2] |
| […] | […] |

*Se nada ficou por entregar, indicar explicitamente: “Todos os itens planeados para esta sprint foram concluídos.”*

---

## 2. Métricas da sprint

### 2.1 Velocidade

- **Story points planeados:** [valor]  
- **Story points entregues:** [valor]  
- **Horas registadas (se aplicável):** [valor]

*(Preencher com os dados reais do vosso quadro Scrum / ferramenta.)*

### 2.2 Burn-down

- **Ferramenta utilizada:** [Jira / Trello / GitHub Projects / Excel / …]  
- **Anexo ou link:** [inserir imagem do burn-down ou link]  

*Se não utilizaram burn-down formal, descrever em uma frase como acompanharam o progresso (daily, lista de tarefas, etc.).*

---

## 3. Principais desafios e aprendizados (retrospectiva)

### 3.1 Obstáculos

| Tipo        | Descrição |
|-------------|-----------|
| Técnico     | [ex.: configuração do ambiente PHP/Composer, Vite, base de dados] |
| Comunicação | […] |
| Processo    | […] |

### 3.2 Lições aprendidas e melhorias para a Sprint 2

- [Ação 1]  
- [Ação 2]  
- [Ação 3]  

---

## 4. Próximos passos

- **Foco sugerido na Sprint 2:** [ex.: gestão de conteúdos por organizador; inscrições em grupos/voluntariado; páginas institucionais dos grupos; alinhamento visual completo com Bootstrap nas páginas de autenticação — ajustar ao backlog real.]  
- **Refinamento do backlog:** [ex.: quebrar histórias grandes; estimar novamente; priorizar com o PO e a entidade beneficiada.]  

---

## 5. Referências para avaliação

| Entregável              | Localização |
|-------------------------|-------------|
| Repositório Git         | [URL] |
| Vídeo de demonstração   | [URL ou ficheiro] |
| Checklist testes manuais | [`checklist-testes-manuais-sprint-1.md`](checklist-testes-manuais-sprint-1.md) |

---

*Fim do relatório.*
