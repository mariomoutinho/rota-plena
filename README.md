# Rota Plena
**Painel de execução da transição para Gestão em TI**

Sistema web pessoal para acompanhar — em forma visual, interativa e executável — todo o plano estratégico de reposicionamento profissional da Aline Rosendo rumo a Gestão de Projetos de TI, PMO, Governança e Transformação Digital. O sistema **nasce preenchido** com o plano do PDF: objetivos, ciclos 30/60/90, tarefas detalhadas, textos prontos para LinkedIn e currículo, calendário editorial de 12 semanas, mini CRM de networking, banco de objeções de entrevista, snapshots de métricas e integração com WhatsApp para lembretes diários.

---

## Stack

| | |
|---|---|
| Backend | PHP 8+ (sem framework) |
| Banco | MySQL 5.7+ ou 8 |
| Frontend | HTML5, CSS3 e JavaScript vanilla |
| Notificações | WhatsApp Cloud API (com fallback simulado) |
| Cron | PHP CLI (`cli/send-daily-reminder.php`) |

Sem dependências externas. Roda em servidor PHP nativo, Apache/Nginx ou hospedagem compartilhada (Hostinger, etc.).

---

## Estrutura

```
aline/
├── public/                    # web root (DocumentRoot)
│   ├── index.php              # front-controller
│   ├── login.php / logout.php
│   └── assets/css/app.css, assets/js/app.js
├── src/
│   ├── bootstrap.php          # config + autoload + sessão + DB
│   ├── Db.php, Auth.php, Router.php, helpers.php
│   ├── controllers/           # 1 controller por painel
│   ├── views/                 # layout + sidebar + topbar + 13 páginas
│   └── services/
│       └── WhatsappService.php
├── database/
│   ├── schema.sql             # 18 tabelas + índices
│   ├── seed.sql               # plano completo da Aline (extraído do PDF)
│   └── install.php            # executa schema+seed e gera hash da senha admin
├── cli/
│   └── send-daily-reminder.php  # cron diário
├── config/config.php
├── .env.example
├── logs/
└── README.md
```

---

## Instalação local

### 1. Pré-requisitos
- PHP 8.0+
- MySQL 5.7+ ou 8
- Extensões PHP: `pdo_mysql`, `curl`, `mbstring`

### 2. Configurar
```bash
cd /caminho/para/aline
cp .env.example .env
# Edite .env e ajuste: DB_HOST, DB_USER, DB_PASSWORD, ADMIN_EMAIL, ADMIN_PASSWORD
```

### 3. Importar banco e gerar usuário admin
O script faz tudo: cria o banco, importa schema, importa seed e gera o `password_hash()` do admin.

```bash
php database/install.php
```

Saída esperada:
```
→ Conectando ao MySQL em 127.0.0.1:3306...
→ Executando schema.sql...
→ Executando seed.sql...

✓ Instalação concluída.
  Login: aline@rotaplena.local
  Senha: rota-plena-2026
  Banco: rota_plena
```

### 4. Subir o servidor

#### Servidor PHP embutido (desenvolvimento)
```bash
php -S 0.0.0.0:8000 -t public public/index.php
```
Acesse `http://localhost:8000/login.php`.

#### Apache / Nginx (produção / Hostinger)
- Aponte o **DocumentRoot** para `/caminho/para/aline/public`.
- Garanta que `mod_rewrite` ou regra equivalente esteja ativa (não é estritamente necessário — todas as URLs usam `index.php?r=...`).
- Permissões de gravação em `/logs/`.

### 5. Primeiro login
- E-mail: o que estiver em `.env` → `ADMIN_EMAIL` (default `aline@rotaplena.local`)
- Senha: `.env` → `ADMIN_PASSWORD` (default `rota-plena-2026`)
- **Mude a senha** em **Configurações → Alterar senha** logo no primeiro acesso.

---

## Funcionalidades por painel

| Rota | Descrição |
|---|---|
| `/index.php` (Painel) | KPIs do dia/semana/ciclo, lista de hoje, prioridades, atrasadas, marcos, metas recorrentes, vitórias e conquistas. |
| `?r=today` (Hoje) | Foco no que precisa ser feito hoje + amanhã + atrasadas. |
| `?r=agenda` | Calendário mensal navegável + visão semanal cronológica. Filtros, badges de carga. |
| `?r=roadmap` (30/60/90) | Três ciclos com ring de progresso, tarefas por ciclo, datas calculadas a partir de hoje. |
| `?r=objectives` | 8 objetivos estratégicos, com "por que importa", indicadores, prazo, tarefas relacionadas. |
| `?r=tasks` | Checklist completo, filtros por categoria/ciclo/status/prioridade, modal de criação, detalhe da tarefa, subtarefas. |
| `?r=linkedin` | 3 headlines, texto pronto do "Sobre", 4 experiências reescritas, top-15 competências, 5 destaques, 14 buscas booleanas (PT/EN). Botão "copiar" + status "aplicado". |
| `?r=resume` | Diagnóstico + versão PMO/TI + versão Governança/TD: títulos, resumos, bullets, checklists. |
| `?r=content` | 24 ideias de post em 12 semanas, 5 ganchos prontos, 3 comentários estratégicos, status (idea/draft/scheduled/published), métricas por post. |
| `?r=networking` | Mini CRM (nome, cargo, empresa, categoria, status, próxima ação), funil em 6 colunas, metas semanais, 3 mensagens prontas, 14 buscas booleanas. |
| `?r=jobs` | Pipeline em 8 status (mapeada → aplicada → triagem → entrevista → avançou/rejeitada), trilha PMO/TI ou Governança/TD, próxima ação por vaga. |
| `?r=interviews` | 5 objeções previstas no plano com: por que surge, mitigação LinkedIn/currículo, resposta sugerida, evidências, pitch final pessoal. |
| `?r=metrics` | Snapshots manuais do LinkedIn, comparação semana a semana, deltas %, tabela histórica. |
| `?r=notifications` | Histórico de envios WhatsApp + botão "disparar resumo agora". |
| `?r=settings` | Perfil, tema claro/escuro, fuso, meta diária/semanal, telefone, hora do lembrete, modo simulado, troca de senha. |

---

## Sistema de celebração

Quando todas as tarefas com `due_date = hoje` ficam concluídas:

1. Modal elegante abre com animação `bounceIn`.
2. Balão estourando (efeito CSS: `balloonFloat` + remoção do balão com escala).
3. 80–140 peças de confete em 7 cores caem da tela.
4. Mensagem motivacional aleatória.
5. Streak de dias consecutivos atualiza automaticamente.
6. Conquistas relevantes ficam desbloqueadas (`first_day`, `streak_7`, `tasks_10`, etc.).
7. Registro de "vitória" no `activity_log` (aparece no Painel em "Vitórias recentes").

Tudo isso é disparado pelo back-end no endpoint POST `action=toggle_task` quando a conclusão completa a meta do dia — o servidor responde com `celebrate: { message, streak }` e o `app.js` exibe o efeito.

---

## Integração WhatsApp

### Modo simulado (default, recomendado para desenvolvimento)
- `.env` → `WHATSAPP_MODE=simulated`
- Toda mensagem é registrada em `notification_logs` + `logs/whatsapp.log`.
- Nada é enviado para a API real.

### Modo "live" (envio real via WhatsApp Cloud API)

1. **Crie um app no Meta for Developers** com produto **WhatsApp Business**.
2. Pegue o **Phone Number ID** e o **Access Token** permanente.
3. **Aprove um template** com nome `rota_plena_daily` (ou outro) em pt_BR. Estrutura mínima sugerida:
   ```
   Categoria: UTILITY
   Idioma:    pt_BR
   Header:    (vazio)
   Body:      "{{1}}"
   Variáveis: {{1}} = corpo do resumo do dia
   ```
4. Edite o `.env`:
   ```
   WHATSAPP_MODE=live
   WHATSAPP_PHONE_NUMBER_ID=SEU_PHONE_ID
   WHATSAPP_ACCESS_TOKEN=SEU_TOKEN_PERMANENTE
   WHATSAPP_TEMPLATE_NAME=rota_plena_daily
   WHATSAPP_TEMPLATE_LANGUAGE=pt_BR
   WHATSAPP_DEFAULT_RECIPIENT=+5581992579809
   ```
5. Em **Configurações → Notificações WhatsApp**, **desligue** o "Modo simulado".
6. Em **Notificações → Disparar agora**, teste.

> **Tokens e credenciais ficam apenas no `.env` do servidor.** O frontend nunca os recebe. O `.env` está listado no `.gitignore`.

### Tipos de mensagem implementados
- `daily_summary`: lista priorizada das tarefas de hoje (até 8), com prioridade e mensagem motivacional.
- Estrutura preparada para `late_alert`, `eod_summary`, `weekly_celebration` (toggles existentes em Configurações; implemente em `WhatsappService` quando quiser ativar).

---

## Cron / agendamento

### Cron diário simples
Envia para todos os usuários ativos no horário fixo de execução do cron:
```cron
30 7 * * * /usr/bin/php /caminho/para/aline/cli/send-daily-reminder.php >> /caminho/para/aline/logs/cron.log 2>&1
```

### Cron a cada minuto, respeitando o horário por usuário
Útil se cada usuário (caso adicione mais depois) quiser receber em horário próprio. O script só dispara se a hora atual = `daily_reminder_time` do usuário.
```cron
* * * * * /usr/bin/php /caminho/para/aline/cli/send-daily-reminder.php --respect-time
```

### Hostinger (cPanel/hPanel)
Em "Cron Jobs":
- Comando: `/usr/bin/php /home/USUARIO/public_html/cli/send-daily-reminder.php --respect-time`
- Frequência: a cada 1 minuto, ou minuto 30 da hora 7 (depende da estratégia).

### Teste manual do cron
```bash
php cli/send-daily-reminder.php
```
Saída esperada:
```
[OK] user 1 (Aline Rosendo) · simulated · Mensagem registrada (modo simulado).
Done. sent=1 skipped=0
```

---

## O que foi extraído do PDF e incorporado

Todo o plano estratégico do PDF foi convertido em estrutura executável dentro do banco. Em particular:

- **Diagnóstico estratégico** (currículo + LinkedIn): visível no painel Currículo.
- **3 opções de headline** prontas com a "Opção 2 (estratégica)" marcada como recomendada.
- **Seção "Sobre" completa**: texto integral pronto para colar no LinkedIn.
- **4 experiências reescritas** (ELRD, Prefeitura/Analista, Rede de Frio, Coletivo Pindorama): título sugerido + bullets prontos.
- **15 competências priorizadas** (Top 15: PMO, Governança, Portfólio, TD, Stakeholders…).
- **5 destaques estratégicos** (currículo, post de reposicionamento, miniportfólio, formação, post de autoridade).
- **Recomendação sobre Página de Serviços**: despublicar durante a busca por vaga.
- **2 trilhas de currículo**: PMO/TI e Governança/Transformação Digital, cada uma com headline, resumo, bullets e checklist.
- **Calendário editorial de 12 semanas com 24 ideias de post**: pilares de storytelling, técnico, gestão-pública→TI e autoridade.
- **5 ganchos prontos + 3 modelos de comentário estratégico + 3 mensagens prontas** (conexão, pós-conexão, gestor/PMO Manager).
- **14 buscas booleanas para LinkedIn**: 6 para recrutadores, 4 para gestores-alvo, 2 para setores (govtech/healthtech), 2 para "vagas em aberto".
- **5 objeções previstas em entrevista** com mitigação no LinkedIn, no currículo, resposta sugerida e campo para escrever evidência e pitch pessoal.
- **8 objetivos estratégicos** com "por que importa", indicadores de sucesso e prazo.
- **3 fases 30/60/90** com datas calculadas a partir do dia da instalação.
- **~22 tarefas iniciais** distribuídas pelos ciclos, com prioridade, prazo, categoria, objetivo associado e bullet de "por que esta tarefa importa".
- **9 metas semanais recorrentes**: 2 posts, 12 comentários, 25 follows, 15 conexões, 4 mensagens, 5 candidaturas, etc.
- **1 snapshot de métricas inicial** (157 impressões 7d, 102 seguidores, 16 views 90d, 9 buscas, 2 posts, 4 comentários) — baseline antes do reposicionamento.

---

## Testes manuais sugeridos

| Cenário | Como testar |
|---|---|
| Login / logout | `/login.php` com credenciais do `.env`; `/logout.php`. |
| Dashboard | `/index.php` — ver KPIs do dia/semana/ciclo, metas recorrentes, vitórias. |
| Concluir tarefa | Clicar no checkbox de qualquer task row. Linha muda visual + toast de sucesso. |
| Disparar celebração | Concluir todas as tarefas com `due_date = hoje` (use a fase 30 dias para encontrá-las). Balão + confete + streak ++. |
| Adiantar tarefa | Botão duplo-chevron na task row. Tarefa salta para hoje. |
| Reagendar tarefa | Botão de calendário na task row → prompt para data. |
| Criar tarefa manual | `?r=tasks` → "+ Nova tarefa". |
| Filtros | `?r=tasks` com qualquer combinação de categoria/ciclo/status/prioridade. |
| Calendário | `?r=agenda` — navegar entre meses, ver carga por dia, badges de overload. |
| Registrar vaga | `?r=jobs` → "+ Registrar vaga". |
| Adicionar contato | `?r=networking` → "+ Adicionar contato". |
| Publicar post | `?r=content` → botão "Publicar" em qualquer linha; modal de detalhe. |
| Snapshot métricas | `?r=metrics` → "+ Lançar snapshot". |
| Notificação WhatsApp simulada | `?r=notifications` → "Disparar resumo do dia"; ver log na tabela e em `logs/whatsapp.log`. |
| Cron CLI | `php cli/send-daily-reminder.php` — saída + log gravado. |
| Tema escuro | Botão de tema no topbar. Persiste em localStorage. |
| Responsivo mobile | DevTools → 375×667 → botão de menu hambúrguer no topbar. |

---

## Segurança

- Senha com `password_hash(..., PASSWORD_DEFAULT)` (bcrypt). Verificação com `password_verify`.
- Sessão PHP nomeada (`rota_plena`).
- **CSRF token** em todas as ações POST (`csrf_check()`); JS envia via `_csrf` no body.
- Todas as queries com `PDO::prepare` + bind (sem concatenação).
- Output via `e()` (= `htmlspecialchars`).
- Telefone do destinatário **nunca é exposto em páginas públicas** — só visível depois do login, em Configurações.
- Credenciais WhatsApp **apenas no `.env`**, fora do `public/`, ignoradas pelo `.gitignore`.
- `.env` no `.gitignore`.

---

## Próximas evoluções sugeridas (fora do escopo da v1)

- Drag-and-drop no calendário para reagendar tarefas.
- Gráfico real (canvas) de evolução das métricas (hoje é tabela + KPIs com delta).
- Envio automático ao final do dia (EOD) e mensagem comemorativa semanal — toggles já existem; basta implementar `sendEodSummary` e `sendWeeklyCelebration` no `WhatsappService` e adicionar comandos CLI.
- Importação de posts publicados via API do LinkedIn (quando o aplicativo for aprovado).
- Backup automático do banco em `cli/`.

---

## Suporte rápido

| Sintoma | Causa provável | Solução |
|---|---|---|
| Tela cinza dizendo "Quase lá" | DB offline ou banco não importado | `php database/install.php` |
| "csrf" em chamada AJAX | Sessão expirou | Recarregar a página |
| `[ERR] WhatsApp live mode but credentials missing` | `WHATSAPP_MODE=live` sem token | Voltar para `simulated` ou configurar token no `.env` |
| Login não aceita senha após `install.php` | `.env` mudou após install | Rode `install.php` novamente — ele regrava o hash |

---

Bom plano e boa execução. **Constância vence pressa.**
