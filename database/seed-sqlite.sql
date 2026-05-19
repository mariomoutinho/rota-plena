-- =====================================================================
-- ROTA PLENA — seed-sqlite.sql
-- Plano estratégico da Aline Rosendo já carregado.
-- Roda depois de schema-sqlite.sql. install.php sobrescreve o hash do admin.
-- =====================================================================

INSERT INTO users (id, name, email, password_hash, phone, timezone, theme, daily_goal, weekly_goal)
VALUES (1, 'Aline Rosendo', 'aline@rotaplena.local', '__PLACEHOLDER__', '+5581992579809', 'America/Recife', 'light', 4, 20);

INSERT INTO notification_settings (user_id, phone_recipient, daily_reminder_time, simulated_mode)
VALUES (1, '+5581992579809', '07:30:00', 1);

-- ---------------------------------------------------------------------
-- TASK CATEGORIES
-- ---------------------------------------------------------------------
INSERT INTO task_categories (slug, name, color, icon, sort_order) VALUES
('linkedin',          'LinkedIn',                       '#0a66c2', 'linkedin',  1),
('resume',            'Currículo',                      '#1e3a8a', 'document',  2),
('highlights',        'Destaques do perfil',            '#1d4ed8', 'star',      3),
('services',          'Página de serviços',             '#6366f1', 'briefcase', 4),
('education',         'Formação e certificações',       '#0d9488', 'mortarboard', 5),
('experience',        'Experiências profissionais',     '#0f766e', 'work',      6),
('seo',               'SEO / indexação',                '#0891b2', 'search',    7),
('networking',        'Networking',                     '#9333ea', 'people',    8),
('content',           'Conteúdo',                       '#c2410c', 'pencil',    9),
('strategic_comments','Comentários estratégicos',       '#b45309', 'chat',      10),
('jobs',              'Vagas e candidaturas',           '#16a34a', 'target',    11),
('interviews',        'Preparação para entrevistas',    '#7c3aed', 'mic',       12),
('metrics',           'Métricas',                       '#475569', 'chart',     13),
('study',             'Estudo / preparação',            '#0ea5e9', 'book',      14);

-- ---------------------------------------------------------------------
-- ROADMAP PHASES — 30 / 60 / 90 dias (datas relativas a hoje)
-- ---------------------------------------------------------------------
INSERT INTO roadmap_phases (user_id, slug, title, subtitle, description, start_day, end_day, start_date, end_date, sort_order) VALUES
(1, 'phase_30', 'Primeiros 30 dias', 'Fundação: perfil, currículo e posicionamento',
 'Reposicionar o LinkedIn, ajustar currículo, completar formações visíveis, despublicar a página de serviços, instalar a tese de transição em todos os pontos de contato.',
 1, 30, date('now'), date('now', '+30 days'), 1),
(1, 'phase_60', 'Dias 31 a 60', 'Ativação: conteúdo, networking e visibilidade',
 'Acelerar publicações, comentários estratégicos, conexões qualificadas e mensagens. Subir aparições em busca, visualizações de perfil e seguidores.',
 31, 60, date('now', '+31 days'), date('now', '+60 days'), 2),
(1, 'phase_90', 'Dias 61 a 90', 'Conversão: candidaturas, entrevistas e métricas',
 'Aplicar para vagas aderentes, conduzir conversas com recrutadores, preparar respostas para objeções, mensurar evolução e ajustar pitch.',
 61, 90, date('now', '+61 days'), date('now', '+90 days'), 3);

-- ---------------------------------------------------------------------
-- OBJECTIVES
-- ---------------------------------------------------------------------
INSERT INTO objectives (user_id, title, description, why_matters, priority, success_indicators, due_date, sort_order, icon) VALUES
(1, 'Reposicionar o LinkedIn',
 'Reescrever headline, Sobre, experiências, competências e destaques para refletir a tese de transição para Gestão de Projetos de TI, PMO e Governança.',
 'O LinkedIn é o canal mais usado por recrutadores e hunters. Hoje o perfil está mais fraco que o currículo — corrigir isso é a maior alavanca de curto prazo.',
 'urgent',
 'Headline atualizado; Sobre reescrito; 5 destaques estratégicos; experiências reescritas; 15+ competências priorizadas.',
 date('now', '+30 days'), 1, 'linkedin'),
(1, 'Ajustar currículo (PMO/TI e Governança/TD)',
 'Manter duas versões: PMO/TI e Governança/Transformação Digital. Cada versão com headline, resumo e bullets adaptados.',
 'Recrutador decide em 7 segundos. Currículo segmentado aumenta drasticamente a taxa de triagem.',
 'high',
 '2 versões finalizadas; bullets revisados; histórico de TI explícito (HORUS, SIES, SEI, PEC).',
 date('now', '+21 days'), 2, 'document'),
(1, 'Melhorar encontrabilidade por recrutadores',
 'Distribuir palavras-chave PT/EN em headline, Sobre, experiências, formação e competências. Ativar sinal "open to work" privado para recrutadores.',
 'O Recruiter do LinkedIn busca termos em múltiplas seções. Encontrabilidade > volume de posts no início.',
 'high',
 '+30 aparições em busca em 30 dias; +20 visualizações de perfil em 30 dias.',
 date('now', '+30 days'), 3, 'search'),
(1, 'Criar rotina de conteúdo (2 posts/semana)',
 'Calendário editorial de 12 semanas com pilares: storytelling, técnico, gestão pública→TI, autoridade.',
 'Conteúdo cria reputação algorítmica e abre portas que candidatura sozinha não abre.',
 'high',
 '24 posts publicados em 12 semanas; pelo menos 1 post viralizando entre recrutadores.',
 date('now', '+84 days'), 4, 'pencil'),
(1, 'Fazer networking estratégico',
 'Seguir, conectar, comentar e enviar mensagens personalizadas para recrutadores, gestores e lideranças-alvo.',
 'A maioria das vagas de PMO/TI passa por indicação ou recrutador ativo antes de aparecer em portais.',
 'high',
 '100 conexões qualificadas em 30 dias; 10 conversas reais com recrutadores em 60 dias.',
 date('now', '+60 days'), 5, 'people'),
(1, 'Aplicar para vagas aderentes',
 'Mapear 30 vagas/mês, adaptar currículo por vaga, registrar candidatura e próxima ação.',
 'Volume com qualidade gera entrevistas. Sem registro, perde-se o controle de follow-ups.',
 'high',
 '20+ candidaturas qualificadas/mês; 5+ entrevistas até dia 90.',
 date('now', '+90 days'), 6, 'target'),
(1, 'Preparar narrativa para entrevistas',
 'Tratar as 5 objeções previstas, escrever respostas pessoais, listar evidências e ensaiar pitch.',
 'Recrutador testará a coerência da transição. Resposta pronta para objeção é fator decisivo.',
 'medium',
 '5 objeções com pitch finalizado; pitch de 60s decorado; evidências consolidadas.',
 date('now', '+75 days'), 7, 'mic'),
(1, 'Acompanhar métricas de evolução',
 'Registrar semanalmente impressões, visualizações de perfil, aparições em busca, seguidores e atividades.',
 'O que não se mede não melhora. Métricas mostram onde investir mais ou redistribuir esforço.',
 'medium',
 'Snapshot semanal de métricas; gráfico de evolução em 90 dias.',
 date('now', '+90 days'), 8, 'chart');

-- ---------------------------------------------------------------------
-- TASKS — FASE 30 DIAS (fundação)
-- Helper subselects: phase_id and category_id obtained inline.
-- ---------------------------------------------------------------------
INSERT INTO tasks (user_id, objective_id, phase_id, category_id, title, description, why_matters, priority, suggested_date, due_date, is_daily_goal, sort_order) VALUES
(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='linkedin'),
 'Aplicar novo headline no LinkedIn',
 'Substituir o headline atual pela opção estratégica: "Gestão de Projetos de TI e Transformação Digital | PMO, Governança e Melhoria Contínua | Negócio ↔ Tecnologia".',
 'Define em 2 segundos para que tipo de vaga você quer ser encontrada. Maior alavanca de SEO do perfil.',
 'urgent', date('now'), date('now'), 1, 10),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='linkedin'),
 'Reescrever a seção "Sobre" do LinkedIn',
 'Aplicar o texto completo da seção Sobre (gerado a partir do plano) com a tese de transição, experiência com HORUS/SIES/SEI/PEC, formação recente e foco profissional.',
 'A seção Sobre é a única narrativa contínua do perfil. Hoje está curta e genérica — perde a tese.',
 'urgent', date('now'), date('now', '+1 day'), 1, 11),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='experience'),
 'Reescrever experiência ELRD (Coordenadora de Serviço)',
 'Aplicar título "Coordenadora de Serviço | Governança Operacional, Processos e Melhoria Contínua" e 5 bullets sobre rituais, processos, riscos, indicadores e articulação.',
 'Espelha o currículo no LinkedIn e instala vocabulário de PMO.',
 'high', date('now', '+2 days'), date('now', '+3 days'), 0, 12),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='experience'),
 'Reescrever experiência Prefeitura (Analista de Suporte Técnico, PNI)',
 'Título "Analista de Suporte Técnico | Processos, Sistemas de Informação e Articulação Operação–Tecnologia" + bullets sobre HORUS, SIES, SEI e PEC.',
 'É o elo mais forte com TI. Precisa ficar muito bem lapidado — é o que mitiga a objeção "nunca trabalhou em TI".',
 'urgent', date('now', '+3 days'), date('now', '+4 days'), 0, 13),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='experience'),
 'Reescrever experiência Responsável Técnica da Rede de Frio',
 'Aplicar bullets sobre operação crítica, controles, indicadores de perdas, padronização e articulação.',
 'Prova gestão de risco e operação crítica — competências altamente transferíveis para projetos.',
 'high', date('now', '+4 days'), date('now', '+5 days'), 0, 14),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='experience'),
 'Reescrever experiência Coletivo Pindorama',
 'Mudar título atual para "Cofundadora | Gestão de Portfólio, Projetos e Operações" e reescrever bullets para reforçar portfólio.',
 'Hoje o cargo atual está muito amplo. Reescrita transforma ruído em prova de gestão de portfólio.',
 'high', date('now', '+5 days'), date('now', '+6 days'), 0, 15),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='highlights'),
 'Limpar Destaques antigos do LinkedIn',
 'Remover o destaque sobre UPE 2017 e qualquer item que não converse com o alvo atual.',
 'A seção Destaques precisa virar vitrine estratégica — não gaveta de posts antigos.',
 'high', date('now', '+1 day'), date('now', '+2 days'), 0, 16),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='highlights'),
 'Adicionar 5 Destaques estratégicos',
 'Criar destaques: 1) Currículo PDF; 2) Post de reposicionamento; 3) Miniportfólio (4 casos); 4) Formação estratégica; 5) Post de autoridade (gestão pública → tecnologia).',
 'Vitrine curada do que importa para o alvo. Recrutador vê em 1 scroll.',
 'high', date('now', '+6 days'), date('now', '+10 days'), 0, 17),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='services'),
 'Despublicar Página de Serviços do LinkedIn',
 'Durante a fase ativa de busca por vaga em TI, despublicar a página de serviços para evitar conflito de sinal (candidata vs. consultora).',
 'A Service Page hoje mistura PMO + SST + GRO/PGR e dispersa o objetivo. Recrutador lê como "vende consultoria".',
 'high', date('now', '+1 day'), date('now', '+2 days'), 0, 18),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='education'),
 'Adicionar Gestão Ágil / Agile Expert ao LinkedIn',
 'Cadastrar a formação que está no currículo mas não aparece no perfil.',
 'Reduz a inconsistência currículo ↔ LinkedIn — é uma formação central para a tese.',
 'high', date('now', '+2 days'), date('now', '+3 days'), 0, 19),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='education'),
 'Adicionar Product Management ao LinkedIn',
 'Cadastrar a formação ausente do perfil.',
 'Mesmo motivo: alinhar currículo ↔ LinkedIn e reforçar repertório de produto digital.',
 'high', date('now', '+2 days'), date('now', '+3 days'), 0, 20),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Reposicionar o LinkedIn'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='linkedin'),
 'Priorizar 15 competências estratégicas',
 'Ordenar competências do perfil para que as 15 principais sejam: Gestão de Projetos de TI, PMO, Governança, Portfólio, Transformação Digital, Processos, Melhoria Contínua, Riscos, Indicadores, Stakeholders, Agile Project Management, Scrum, Planejamento Estratégico, Business-IT Alignment, Liderança.',
 'O Recruiter captura competências em todo o perfil. Ordem importa.',
 'high', date('now', '+4 days'), date('now', '+7 days'), 0, 21),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Melhorar encontrabilidade por recrutadores'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='seo'),
 'Ativar sinal "Open to Work" privado para recrutadores',
 'No LinkedIn, ativar a opção "Open to Work" visível apenas para recrutadores, listando os cargos-alvo.',
 'Dobrar/triplicar aparições em busca do Recruiter sem mudar o perfil público.',
 'urgent', date('now'), date('now'), 1, 22),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Melhorar encontrabilidade por recrutadores'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='seo'),
 'Configurar preferências de candidatura no LinkedIn',
 'Listar cargos: Analista de Projetos de TI Pleno, Analista de PMO Pleno, Especialista de Governança, Analista de Portfólio, Coordenadora de Projetos Digitais, Analista de Transformação Digital.',
 'Os filtros do LinkedIn batem com esses títulos — alinhar aumenta match score.',
 'high', date('now', '+1 day'), date('now', '+2 days'), 0, 23),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Ajustar currículo (PMO/TI e Governança/TD)'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='resume'),
 'Finalizar versão de currículo PMO/TI',
 'Título profissional, resumo e bullets focados em Gestão de Projetos de TI, PMO, Governança e Portfólio.',
 'Cada vaga PMO/TI vai usar esta versão como base.',
 'urgent', date('now', '+7 days'), date('now', '+10 days'), 0, 24),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Ajustar currículo (PMO/TI e Governança/TD)'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='resume'),
 'Finalizar versão de currículo Governança/Transformação Digital',
 'Mesma trajetória, mas com ênfase em processos, governança, melhoria contínua e transformação organizacional.',
 'Trilha secundária; abre setores fora de tech puro (consultoria, setor público, healthtech).',
 'high', date('now', '+10 days'), date('now', '+14 days'), 0, 25),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Ajustar currículo (PMO/TI e Governança/TD)'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='resume'),
 'Revisar currículo para destacar HORUS, SIES, SEI e PEC',
 'Garantir que sistemas de informação apareçam com destaque no bloco da Prefeitura.',
 'Esse trecho é o elo mais valioso da transição — precisa ser inequívoco.',
 'urgent', date('now', '+2 days'), date('now', '+3 days'), 0, 26),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Criar rotina de conteúdo (2 posts/semana)'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='content'),
 'Publicar post de reposicionamento',
 'Post: "Minha transição para Gestão de Projetos de TI não começou do zero" — narrar como gestão de operação crítica se converte em gestão de projetos.',
 'Marco simbólico: comunica a transição. Vira destaque do perfil.',
 'high', date('now', '+5 days'), date('now', '+7 days'), 1, 27),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Criar rotina de conteúdo (2 posts/semana)'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='content'),
 'Montar calendário editorial de 12 semanas',
 'Definir 24 ideias de post (2/semana) distribuídas entre pilares: storytelling, técnico, gestão pública→TI, autoridade.',
 'Sem calendário, conteúdo vira reativo. Calendário garante constância de 90 dias.',
 'high', date('now', '+3 days'), date('now', '+5 days'), 0, 28),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Fazer networking estratégico'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='networking'),
 'Mapear 30 recrutadores de tecnologia',
 'Usar as buscas booleanas (ver painel Networking) — 10 Recife/PE, 10 Brasil remoto, 10 setores-alvo (govtech/healthtech).',
 'Sem lista, comentário e mensagem viram ruído. Lista bem feita = base de operações.',
 'high', date('now', '+1 day'), date('now', '+4 days'), 0, 29),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Fazer networking estratégico'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_30'),
    (SELECT id FROM task_categories WHERE slug='networking'),
 'Atingir meta semanal: 25 follows + 15 conexões + 12 comentários + 3 mensagens',
 'Distribuição: Seg 5 conexões, Ter comentários, Qua mensagens, Qui follows, Sex revisão.',
 'É a meta semanal central. Repetir 4x = base sólida de visibilidade.',
 'high', date('now'), date('now', '+7 days'), 0, 30);

-- ---------------------------------------------------------------------
-- TASKS — FASE 60 DIAS
-- ---------------------------------------------------------------------
INSERT INTO tasks (user_id, objective_id, phase_id, category_id, title, description, why_matters, priority, suggested_date, due_date, sort_order) VALUES
(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Criar rotina de conteúdo (2 posts/semana)'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_60'),
    (SELECT id FROM task_categories WHERE slug='content'),
 'Publicar 8 posts (semanas 5–8)',
 '2 storytelling + 2 técnicos + 2 gestão pública→TI + 2 autoridade.',
 'Meio do plano é onde a constância vira reputação algorítmica.',
 'high', date('now', '+30 days'), date('now', '+60 days'), 40),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Criar rotina de conteúdo (2 posts/semana)'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_60'),
    (SELECT id FROM task_categories WHERE slug='strategic_comments'),
 'Manter 12 comentários estratégicos/semana',
 'Comentar em posts de recrutadores, gestores de TI e lideranças de transformação digital, sempre agregando perspectiva de gestão.',
 'Comentário em post de recrutador tem mais ROI que post próprio quando o perfil ainda é pequeno.',
 'high', date('now', '+30 days'), date('now', '+60 days'), 41),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Fazer networking estratégico'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_60'),
    (SELECT id FROM task_categories WHERE slug='networking'),
 'Enviar 3–5 mensagens pós-conexão/semana',
 'Após conexão aceita, enviar mensagem curta personalizada citando algo do perfil/post da pessoa.',
 'Conexão sem mensagem é número. Mensagem transforma número em conversa.',
 'high', date('now', '+30 days'), date('now', '+60 days'), 42),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Melhorar encontrabilidade por recrutadores'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_60'),
    (SELECT id FROM task_categories WHERE slug='metrics'),
 'Snapshot semanal de métricas LinkedIn',
 'Lançar manualmente: impressões 7d, visualizações de perfil 90d, aparições em busca, seguidores, posts, comentários.',
 'Sem medir, não dá pra ajustar. Snapshot semanal já basta.',
 'medium', date('now', '+30 days'), date('now', '+60 days'), 43),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Aplicar para vagas aderentes'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_60'),
    (SELECT id FROM task_categories WHERE slug='jobs'),
 'Começar candidaturas qualificadas (5/semana)',
 'Adaptar currículo por vaga, registrar candidatura no painel Vagas, planejar próxima ação.',
 'A partir de 30 dias o perfil já está pronto — é hora de converter visibilidade em entrevista.',
 'high', date('now', '+30 days'), date('now', '+60 days'), 44);

-- ---------------------------------------------------------------------
-- TASKS — FASE 90 DIAS
-- ---------------------------------------------------------------------
INSERT INTO tasks (user_id, objective_id, phase_id, category_id, title, description, why_matters, priority, suggested_date, due_date, sort_order) VALUES
(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Aplicar para vagas aderentes'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_90'),
    (SELECT id FROM task_categories WHERE slug='jobs'),
 'Intensificar candidaturas (até 20/mês)',
 'Volume com qualidade. Priorizar vagas pleno em PMO/TI e governança/TD.',
 'Lei dos grandes números aplicada com critério: entrevistas saem do volume qualificado.',
 'urgent', date('now', '+60 days'), date('now', '+90 days'), 50),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Preparar narrativa para entrevistas'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_90'),
    (SELECT id FROM task_categories WHERE slug='interviews'),
 'Treinar pitch de 60 segundos',
 'Decorar e ensaiar o pitch: gestão complexa + interface com sistemas + formação recente + foco em PMO/TI.',
 'Em entrevista, os primeiros 60 segundos definem a percepção.',
 'high', date('now', '+60 days'), date('now', '+70 days'), 51),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Preparar narrativa para entrevistas'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_90'),
    (SELECT id FROM task_categories WHERE slug='interviews'),
 'Preparar respostas para as 5 objeções',
 'Ver painel Entrevistas — escrever resposta pessoal e evidência para cada uma.',
 'Recrutador testa coerência da transição. Resposta pronta é fator decisivo.',
 'urgent', date('now', '+60 days'), date('now', '+75 days'), 52),

(1, (SELECT id FROM objectives WHERE user_id=1 AND title='Acompanhar métricas de evolução'),
    (SELECT id FROM roadmap_phases WHERE user_id=1 AND slug='phase_90'),
    (SELECT id FROM task_categories WHERE slug='metrics'),
 'Revisão de 90 dias',
 'Comparar snapshots: o que evoluiu, o que não, e onde investir mais.',
 'Sem revisão, plano vira hábito sem direção.',
 'high', date('now', '+87 days'), date('now', '+90 days'), 53);

-- ---------------------------------------------------------------------
-- SUBTASKS
-- ---------------------------------------------------------------------
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Copiar texto da seção Sobre do painel LinkedIn', 1
FROM tasks WHERE user_id=1 AND title='Reescrever a seção "Sobre" do LinkedIn';
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Colar no LinkedIn, revisar quebras de linha', 2
FROM tasks WHERE user_id=1 AND title='Reescrever a seção "Sobre" do LinkedIn';
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Marcar como aplicado no painel LinkedIn', 3
FROM tasks WHERE user_id=1 AND title='Reescrever a seção "Sobre" do LinkedIn';

INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Identificar 10 recrutadores Recife/PE', 1
FROM tasks WHERE user_id=1 AND title='Mapear 30 recrutadores de tecnologia';
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Identificar 10 recrutadores Brasil remoto', 2
FROM tasks WHERE user_id=1 AND title='Mapear 30 recrutadores de tecnologia';
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Identificar 10 recrutadores govtech/healthtech', 3
FROM tasks WHERE user_id=1 AND title='Mapear 30 recrutadores de tecnologia';

-- ---------------------------------------------------------------------
-- RECURRING GOALS
-- ---------------------------------------------------------------------
INSERT INTO recurring_goals (user_id, slug, label, category_slug, target_per_week, icon, color) VALUES
(1, 'posts_week',       'Publicar 2 posts por semana',          'content',           2, 'pencil', '#c2410c'),
(1, 'comments_week',    'Comentários estratégicos',             'strategic_comments',12, 'chat',   '#b45309'),
(1, 'follows_week',     'Seguir 25 perfis estratégicos',        'networking',       25, 'people', '#9333ea'),
(1, 'connections_week', 'Enviar 15 conexões qualificadas',      'networking',       15, 'people', '#7c3aed'),
(1, 'messages_week',    'Mensagens pós-conexão (3–5)',          'networking',        4, 'chat',   '#a21caf'),
(1, 'applications_week','Candidaturas qualificadas',            'jobs',              5, 'target', '#16a34a'),
(1, 'metrics_week',     'Revisar métricas do LinkedIn',         'metrics',           1, 'chart',  '#475569'),
(1, 'evidence_week',    'Atualizar evidências / miniportfólio', 'highlights',        1, 'star',   '#1d4ed8'),
(1, 'review_plan_week', 'Revisar evolução do plano',            'metrics',           1, 'chart',  '#0f766e');

-- ---------------------------------------------------------------------
-- LINKEDIN BLOCKS
-- ---------------------------------------------------------------------
INSERT INTO linkedin_blocks (user_id, block_type, title, suggested_text, sort_order) VALUES
(1, 'headline', 'Headline — Opção 1 (conservadora)',
 'Gestão de Projetos de TI | PMO | Governança, Processos e Indicadores | Liderança de Times', 1),
(1, 'headline', 'Headline — Opção 2 (estratégica) [RECOMENDADA]',
 'Gestão de Projetos de TI e Transformação Digital | PMO, Governança e Melhoria Contínua | Negócio ↔ Tecnologia', 2),
(1, 'headline', 'Headline — Opção 3 (orientada a busca)',
 'PMO | IT Project Management | Gestão de Projetos de TI | Agile, Scrum, Governança, Portfólio, Riscos e Stakeholders', 3),

(1, 'about', 'Seção "Sobre" — texto completo',
 'Atuo na interseção entre gestão, processos, governança e tecnologia, com 10 anos de experiência liderando operações complexas, equipes multidisciplinares e rotinas de execução que exigem previsibilidade, articulação entre áreas e tomada de decisão orientada por dados.

Ao longo da minha trajetória, estruturei fluxos de trabalho, padronizei processos, acompanhei riscos e indicadores, conduzi rituais de planejamento e monitoramento, e apoiei equipes na transformação de prioridades em entregas concretas.

Minha transição para Gestão de Projetos de TI, PMO e Transformação Digital nasce dessa experiência prática. Na Prefeitura do Recife, atuei em interface com demandas de tecnologia e implantação de sistemas de informação como HORUS, SIES, SEI e PEC, funcionando como ponte entre operação, negócio e uso efetivo das soluções.

Tenho formação recente em Gestão de Projetos de TI, Gestão Ágil, Product Management e Engenharia e Arquitetura de Dados, ampliando meu repertório para atuar em ambientes que demandam coordenação de projetos, governança de portfólio, melhoria contínua, gestão de stakeholders, indicadores e alinhamento entre negócio e tecnologia.

Meu foco profissional está em oportunidades relacionadas a Projetos de TI, PMO, Governança, Processos Digitais, Gestão Ágil e Transformação Digital, especialmente em contextos que valorizem execução consistente, visão sistêmica e capacidade de conectar pessoas, processos e resultados.', 10),

(1, 'experience', 'ELRD — Coordenadora de Serviço (título sugerido)',
 'Coordenadora de Serviço | Governança Operacional, Processos e Melhoria Contínua

• Condução de rotinas de planejamento, alinhamentos de execução, revisões e retrospectivas, ampliando visibilidade, cadência e previsibilidade das entregas.
• Estruturação de processos de trabalho, POPs, checklists e fluxos operacionais, fortalecendo governança leve e redução de retrabalho.
• Gestão de riscos, impedimentos e planos de ação, com acompanhamento de prioridades, responsáveis e status de execução.
• Uso de indicadores de performance, qualidade, prazos e produtividade para apoiar decisões, ajustes de capacidade e evolução do time.
• Articulação entre diferentes atores institucionais para garantir alinhamento, priorização e sustentação das ações.', 20),

(1, 'experience', 'Prefeitura do Recife — Analista de Suporte Técnico, PNI',
 'Analista de Suporte Técnico | Processos, Sistemas de Informação e Articulação Operação–Tecnologia

• Apoio ao planejamento, monitoramento e governança de ações estratégicas, garantindo alinhamento entre áreas e acompanhamento de entregas.
• Atuação na interface entre operação, usuários e demandas de tecnologia durante a implantação e uso de sistemas como HORUS, SIES, SEI e PEC.
• Tradução de necessidades operacionais em fluxos, orientações de uso, capacitações e acompanhamento de adesão aos sistemas.
• Condução de alinhamentos e treinamentos com equipes, fortalecendo padronização, qualidade do uso e sustentação das rotinas.
• Monitoramento de indicadores e gargalos operacionais para apoiar melhoria contínua e maior eficiência dos processos.', 21),

(1, 'experience', 'Prefeitura do Recife — Responsável Técnica da Rede de Frio',
 '• Coordenação de operação crítica com alto nível de responsabilidade, confiabilidade e conformidade.
• Estruturação de rotinas de planejamento e acompanhamento para execução previsível e prevenção de falhas.
• Implantação e sustentação de controles e indicadores de perdas, riscos, qualidade e performance.
• Padronização de processos críticos e fortalecimento da tomada de decisão baseada em dados.
• Articulação com múltiplos atores para priorização, resolução de problemas e continuidade operacional.', 22),

(1, 'experience', 'Coletivo Pindorama — Cofundadora (título sugerido)',
 'Cofundadora | Gestão de Portfólio, Projetos e Operações

• Coordenação de iniciativas simultâneas em saúde, educação e economia criativa, estruturando planejamento, priorização e acompanhamento de entregas.
• Organização de fluxos operacionais, responsabilidades, calendário de execução e comunicação entre frentes do ecossistema.
• Desenvolvimento de processos de governança e acompanhamento de projetos em estágio de implantação e expansão.
• Articulação com parceiros, fornecedores e equipes para transformar ideias em planos de ação e execução concreta.', 23),

(1, 'skills', 'Top 15 competências (ordem recomendada)',
 '1. Gestão de Projetos de TI
2. PMO
3. Governança de Projetos
4. Gestão de Portfólio
5. Transformação Digital
6. Gestão de Processos
7. Melhoria Contínua
8. Gestão de Riscos
9. Indicadores de Performance
10. Gestão de Stakeholders
11. Agile Project Management
12. Scrum
13. Planejamento Estratégico
14. Business-IT Alignment
15. Liderança de Times', 30),

(1, 'featured', 'Destaque 1 — Currículo estratégico',
 'PDF: Currículo | Gestão de Projetos de TI, PMO e Governança', 40),
(1, 'featured', 'Destaque 2 — Post de reposicionamento',
 '"Minha transição para Gestão de Projetos de TI não começou do zero." Post-marco que conecta operação crítica a gestão de projetos.', 41),
(1, 'featured', 'Destaque 3 — Miniportfólio (4 casos)',
 'PDF 1–2 páginas: (1) Interface operação ↔ tecnologia com HORUS/SIES/SEI/PEC; (2) Gestão de riscos e indicadores na Rede de Frio; (3) Padronização de fluxos e processos; (4) Governança e acompanhamento de equipes.', 42),
(1, 'featured', 'Destaque 4 — Formação estratégica',
 'Arte/post reunindo: Pós em Gestão de Projetos de TI, Gestão Ágil/Agile Expert, Product Management e Engenharia & Arquitetura de Dados.', 43),
(1, 'featured', 'Destaque 5 — Conteúdo de autoridade',
 'Post: "O que a gestão pública me ensinou sobre projetos, prioridade e execução — e por que isso importa em tecnologia."', 44),

(1, 'services', 'Página de Serviços — recomendação: DESPUBLICAR durante a busca',
 'Motivo: hoje a página mistura PMO + SST + GRO/PGR e cria conflito de sinal (candidata vs. consultora). Despublicar reduz dispersão. Reativar só se decidir manter duplo posicionamento explícito.', 50);

-- ---------------------------------------------------------------------
-- BOOLEAN SEARCHES + MESSAGES + COMMENTS + HOOKS
-- ---------------------------------------------------------------------
INSERT INTO content_snippets (user_id, kind, title, body, sort_order) VALUES
(1, 'boolean_search', 'Recrutadores — Recife / Pernambuco',
 '("Tech Recruiter" OR "IT Recruiter" OR "Recrutador de Tecnologia") AND (Recife OR Pernambuco)', 1),
(1, 'boolean_search', 'Talent Acquisition de TI — PE',
 '("Talent Acquisition" AND Tecnologia) AND (Recife OR Pernambuco)', 2),
(1, 'boolean_search', 'Headhunters TI — PE',
 '("Headhunter" OR "Executive Search") AND (TI OR Tecnologia) AND Pernambuco', 3),
(1, 'boolean_search', 'Recrutadores Brasil remoto',
 '("Tech Recruiter" OR "IT Recruiter") AND Brasil', 4),
(1, 'boolean_search', 'TA + remoto',
 '("Talent Acquisition" OR Recruiter) AND (Tecnologia OR TI) AND remoto', 5),
(1, 'boolean_search', 'Recrutadores de PMO',
 '("Recrutadora" OR "Recrutador") AND ("PMO" OR "Projetos de TI")', 6),
(1, 'boolean_search', 'Gerentes de Projetos de TI — BR',
 '("Gerente de Projetos de TI" OR "IT Project Manager") AND Brasil', 7),
(1, 'boolean_search', 'PMO Managers — BR',
 '("PMO Manager" OR "Gerente de PMO") AND Brasil', 8),
(1, 'boolean_search', 'Head de Transformação Digital',
 '("Head de Transformação Digital" OR "Digital Transformation Lead") AND Brasil', 9),
(1, 'boolean_search', 'Governança de Projetos',
 '("Gerente de Governança" OR "Project Governance") AND Tecnologia', 10),
(1, 'boolean_search', 'Govtech / Healthtech',
 '("PMO" OR "Projetos de TI") AND (govtech OR healthtech)', 11),
(1, 'boolean_search', 'TD em saúde e setor público',
 '("Transformação Digital" OR "Digital Transformation") AND (saúde OR governo OR setor público)', 12),
(1, 'boolean_search', 'Vagas postadas por recrutadores',
 '("vaga" AND "PMO") AND Recruiter', 13),
(1, 'boolean_search', 'Estamos contratando — Projetos de TI',
 '("estamos contratando" AND "projetos de TI")', 14),

(1, 'message', 'Pedido de conexão — recrutador(a)',
 'Olá, [NOME]. Acompanho seu trabalho com vagas em [TI/PMO]. Estou em transição para Gestão de Projetos de TI, com 10 anos de experiência em operações complexas, processos e governança, e adoraria me conectar para ficar próxima das oportunidades que você mapeia.', 1),
(1, 'message', 'Mensagem pós-conexão — recrutador(a)',
 'Obrigada pela conexão, [NOME]! Caso surja alguma vaga pleno em PMO, projetos de TI, governança ou transformação digital — presencial em Recife/PE ou remoto — fico feliz em conversar. Compartilho rapidamente meu foco: gestão de projetos, processos e governança, com experiência prática em interface operação↔TI (HORUS, SIES, SEI, PEC) e formação recente em Gestão de Projetos de TI, Gestão Ágil e Product Management.', 2),
(1, 'message', 'Mensagem para gestor(a) de TI / PMO Manager',
 'Olá, [NOME]. Acompanho seus posts sobre [TEMA] e venho aprendendo bastante com a perspectiva que você compartilha. Estou em transição para Gestão de Projetos de TI, com bagagem em operação crítica, processos e governança no setor público, e ficaria honrada de me conectar. Se um dia fizer sentido trocar uma ideia, será um prazer.', 3),

(1, 'comment', 'Comentário em post de recrutador (vaga PMO)',
 'Excelente recorte de vaga, [NOME]. Em ambientes onde a operação é crítica, PMO ganha valor especialmente em três pontos: cadência de rituais, indicadores acionáveis e governança leve de stakeholders. Compartilho o post — pode ajudar a rede.', 4),
(1, 'comment', 'Comentário em post sobre gestão ágil',
 'Concordo, [NOME]. Mais do que cerimônia, ágil pra mim é cadência + clareza de prioridade + remoção rápida de impedimentos. Em operações onde liderei (saúde, Rede de Frio, política pública), o que sustentou os resultados foi exatamente esse trio aplicado com pragmatismo.', 5),
(1, 'comment', 'Comentário em post sobre transformação digital',
 'Tem um ponto que sempre volto: TD começa pela adoção. A melhor tecnologia falha sem fluxos, capacitação e indicadores de uso. Quando coordenei a implantação de sistemas como HORUS, SIES e SEI, ficou claro que governança da adoção é tão crítica quanto a escolha da ferramenta.', 6),

(1, 'hook', 'Gancho — gestão pública → TI',
 'O que ninguém te conta sobre quem migra da gestão pública para TI...', 1),
(1, 'hook', 'Gancho — operação crítica',
 'Coordenei uma Rede de Frio. Eis o que aprendi sobre gestão de risco — e por que isso importa em projetos de TI.', 2),
(1, 'hook', 'Gancho — adoção de sistemas',
 'A tecnologia mais cara do mundo falha quando ninguém usa direito. Falando do trabalho de quem cuida da adoção.', 3),
(1, 'hook', 'Gancho — PMO leve',
 'PMO não precisa ser burocracia. Te mostro 3 rituais que sustentam projetos sem travar o time.', 4),
(1, 'hook', 'Gancho — indicadores',
 '"O que não se mede não melhora" — clichê. Mas o que ninguém te conta é COMO escolher os 5 indicadores certos.', 5);

-- ---------------------------------------------------------------------
-- CONTENT POSTS — 24 ideias / 12 semanas
-- ---------------------------------------------------------------------
INSERT INTO content_posts (user_id, title, pillar, format, hook, suggested_week, status, sort_order) VALUES
(1, 'Minha transição para Gestão de Projetos de TI não começou do zero', 'storytelling', 'post', 'O que ninguém te conta sobre quem migra da gestão pública para TI...', 1, 'idea', 1),
(1, 'O que coordenar a Rede de Frio me ensinou sobre gestão de risco', 'storytelling', 'post', 'Coordenei uma Rede de Frio. Eis o que aprendi sobre gestão de risco — e por que isso importa em projetos de TI.', 1, 'idea', 2),
(1, '3 rituais de PMO que funcionam sem virar burocracia', 'técnico', 'carrossel', 'PMO não precisa ser burocracia. Te mostro 3 rituais que sustentam projetos sem travar o time.', 2, 'idea', 3),
(1, 'Adoção de sistemas: a parte mais subestimada da transformação digital', 'gestão pública→TI', 'post', 'A tecnologia mais cara do mundo falha quando ninguém usa direito.', 2, 'idea', 4),
(1, '5 indicadores essenciais para PMO de operação crítica', 'autoridade', 'carrossel', '"O que não se mede não melhora" — clichê. Mas o que ninguém te conta é COMO escolher os 5 indicadores certos.', 3, 'idea', 5),
(1, 'O que a gestão pública me ensinou sobre projetos, prioridade e execução', 'storytelling', 'post', 'Antes de pensar em metodologia ágil, eu já gerenciava risco diariamente. Veja como.', 3, 'idea', 6),
(1, 'HORUS, SIES, SEI, PEC: quando o gestor vira ponte entre operação e TI', 'gestão pública→TI', 'post', 'Você sabe o que essas 4 siglas têm a ver com governança de projetos?', 4, 'idea', 7),
(1, 'Stakeholder não é "parte interessada" — é fator de risco', 'técnico', 'carrossel', 'Repensei como mapear stakeholders depois de errar com um.', 4, 'idea', 8),
(1, 'Governança leve: 4 perguntas que substituem 10 reuniões', 'autoridade', 'carrossel', 'Você não precisa de comitê. Precisa de 4 perguntas certas.', 5, 'idea', 9),
(1, 'Por que aceitei estudar TI depois dos 30 (e por que era óbvio)', 'storytelling', 'post', 'Aos 30+, decidi voltar a estudar. Não foi corajoso — foi estratégico.', 5, 'idea', 10),
(1, 'A planilha de riscos que salvou uma operação crítica', 'técnico', 'post', 'Risco não evita acidente. Plano de mitigação, sim.', 6, 'idea', 11),
(1, 'Setor público forma os melhores PMOs que ninguém vê', 'gestão pública→TI', 'post', 'Tese controversa. Te conto o porquê.', 6, 'idea', 12),
(1, 'O dia em que entendi que processo não é inimigo da agilidade', 'autoridade', 'post', 'Toda equipe ágil que vi funcionar tinha processo. Só não tinha burocracia.', 7, 'idea', 13),
(1, '3 reuniões que você pode eliminar amanhã (e como)', 'técnico', 'carrossel', 'Sua próxima retro pode começar com isso aqui.', 7, 'idea', 14),
(1, 'Liderança técnica vs liderança de operação: o que tive que reaprender', 'storytelling', 'post', 'O time não muda. Você muda — e o time responde.', 8, 'idea', 15),
(1, 'Como medir adesão de um sistema (sem questionário chato)', 'técnico', 'carrossel', 'Medir uso é arte. Te mostro 4 indicadores fáceis.', 8, 'idea', 16),
(1, 'Transformação digital no setor público é diferente — e bom que seja', 'gestão pública→TI', 'post', 'Sim, é mais lento. Não, isso não é só ruim.', 9, 'idea', 17),
(1, 'POPs salvam projetos. Aqui está a estrutura que sempre uso.', 'técnico', 'carrossel', 'Procedimento operacional não é manual chato. É memória da equipe.', 9, 'idea', 18),
(1, 'Quando rejeitei uma certificação cara — e o que aprendi', 'autoridade', 'post', 'Certificação não substitui repertório. Mas em alguns casos, acelera muito.', 10, 'idea', 19),
(1, 'O ritual mais subestimado de PMO: a revisão semanal', 'autoridade', 'post', '20 minutos por semana mudaram a previsibilidade do meu time.', 10, 'idea', 20),
(1, 'Carreira em transição: o que aprendi pivotando aos 30+', 'storytelling', 'post', 'Transição não é zerar — é traduzir.', 11, 'idea', 21),
(1, 'Healthtech e govtech: por que faço sentido pra esses setores', 'gestão pública→TI', 'post', 'Compreender o domínio é metade do trabalho de PMO.', 11, 'idea', 22),
(1, 'Análise de dados básica pra PMO: 5 perguntas, 5 visualizações', 'técnico', 'carrossel', 'Você não precisa de Power BI avançado. Precisa de 5 perguntas certas.', 12, 'idea', 23),
(1, '90 dias de Rota Plena: o que mudou no meu LinkedIn (e na minha cabeça)', 'storytelling', 'post', 'Diário aberto de quem está mudando de carreira em público.', 12, 'idea', 24);

-- ---------------------------------------------------------------------
-- INTERVIEW OBJECTIONS
-- ---------------------------------------------------------------------
INSERT INTO interview_objections (user_id, objection, why_arises, linkedin_fix, resume_fix, interview_reply, evidence, sort_order) VALUES
(1, 'Ela nunca trabalhou formalmente em TI',
 'Histórico não tem cargos com título "TI" — recrutador lê apenas títulos no scroll inicial.',
 'Destacar interface operação↔TI nos bullets das experiências; competências de PMO/TI no topo; headline explícito.',
 'Bullet sobre HORUS, SIES, SEI, PEC com clareza de papel (ponte operação↔TI); título profissional alinhado à vaga.',
 '"Atuei formalmente como ponte entre operação, usuários e demandas de tecnologia, conduzindo a adoção dos sistemas HORUS, SIES, SEI e PEC. Isso é trabalho de TI aplicado — tradução de necessidade em fluxo e sustentação do uso. Hoje complemento essa experiência com pós em Gestão de Projetos de TI, Gestão Ágil e Product Management."',
 'Documentos de capacitação, registros de uso dos sistemas, atas de reunião, formação recente.', 1),

(1, 'Experiência concentrada no setor público',
 'Recrutador de produto/tech assume baixa velocidade e baixo contato com práticas modernas.',
 'Conteúdo sobre processos, indicadores e adoção; comentários em posts de tech privado; visibilidade em govtech/healthtech.',
 'Bullets focados em resultados (cadência, redução de retrabalho, indicadores), não em atribuições estatutárias.',
 '"O setor público me forçou a operar com escassez, alta complexidade de stakeholders e zero margem para erro. Aprendi a entregar com governança leve e indicadores acionáveis — habilidades que se traduzem direto em ambiente privado, especialmente em govtech e healthtech."',
 'Métricas de operação, projetos concluídos com indicadores claros.', 2),

(1, 'Parece mais saúde do que tecnologia',
 'Formação em Enfermagem e cargos em saúde dominam a leitura visual.',
 'Headline e Sobre não mencionam saúde como identidade central; experiências reescritas com vocabulário de PMO.',
 'Título profissional alinhado à vaga; resumo focado em gestão; saúde fica no histórico, não no topo.',
 '"Saúde foi meu campo de prática, mas não é minha identidade profissional. O que eu fiz nesses ambientes foi gestão de operação crítica, governança de processos e implantação de sistemas. É essa bagagem que quero aplicar em PMO/TI."',
 'Carreira em coordenação e implantação, não em cuidado direto.', 3),

(1, 'Falta vivência em squads',
 'Vagas modernas esperam familiaridade com cerimônias de produto digital.',
 'Conteúdo sobre cerimônias, retrospectivas, kanban aplicado a operação; mostrar facilitação.',
 'Bullets explícitos: "condução de planejamento, revisões e retrospectivas" — em ELRD já aplica isso.',
 '"Conduzo rituais de planejamento, revisão e retrospectiva há anos, mesmo fora de squad formal. Tenho formação em Gestão Ágil e estou pronta para operar dentro da nomenclatura e cadência de um squad. O que muda é o vocabulário, não a competência."',
 'Rituais conduzidos, formação Agile Expert, leituras recentes.', 4),

(1, 'Nível pleno pode ser questionado',
 'Histórico fora de TI gera dúvida sobre senioridade técnica.',
 'Mostrar liderança de equipe, escopo gerenciado, indicadores e responsabilidade financeira/operacional nos bullets.',
 'Quantificar: tamanho do time, volume da operação, indicadores acompanhados.',
 '"Sou pleno em gestão — gerencio operação crítica, equipes multidisciplinares e indicadores há 10 anos. Em TI, sou junior em algumas ferramentas, mas pleno em raciocínio de gestão de projetos. Minha curva de aprendizado em tooling é rápida porque a base de gestão já está sólida."',
 'Tempo no cargo, tamanho do time, escopo gerenciado.', 5);

-- ---------------------------------------------------------------------
-- ACHIEVEMENTS
-- ---------------------------------------------------------------------
INSERT INTO achievements (user_id, slug, title, description, icon) VALUES
(1, 'first_day',        'Primeiro dia concluído',         'Você concluiu a meta de hoje. Constância começa assim.',           'flag'),
(1, 'streak_7',         '7 dias de consistência',         'Uma semana inteira em movimento. Isso muda o algoritmo do hábito.','fire'),
(1, 'tasks_10',         '10 tarefas concluídas',          'Da estratégia para a execução: 10 tarefas riscadas.',              'check'),
(1, 'first_post',       'Primeiro post publicado',        'Você apareceu. Agora o algoritmo conhece sua voz.',                'megaphone'),
(1, 'networking_w1',    'Primeira semana de networking',  'Meta semanal de conexões cumprida. A rede começou a se mover.',    'people'),
(1, 'first_application','Primeira candidatura',           'Você converteu visibilidade em movimento concreto.',               'target'),
(1, 'plan_30',          '30 dias de plano em execução',   'Um mês inteiro de Rota Plena. A base está construída.',            'trophy');

-- ---------------------------------------------------------------------
-- METRICS — snapshot inicial (baseline do PDF)
-- ---------------------------------------------------------------------
INSERT INTO metrics_snapshots (user_id, snapshot_date, impressions_7d, profile_views_90d, search_appearances,
                                followers, posts_count, comments_count, note)
VALUES (1, date('now'), 157, 16, 9, 102, 2, 4,
        'Snapshot inicial extraído do PDF. Baseline antes do reposicionamento.');

-- ---------------------------------------------------------------------
-- ACTIVITY LOG
-- ---------------------------------------------------------------------
INSERT INTO activity_log (user_id, kind, message)
VALUES (1, 'system', 'Plano Rota Plena carregado a partir do PDF estratégico.');
