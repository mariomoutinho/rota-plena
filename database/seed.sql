-- =====================================================================
-- ROTA PLENA — seed.sql
-- Contém todo o plano estratégico de transição da Aline Rosendo
-- (extraído do PDF) já organizado em objetivos, ciclos 30/60/90,
-- tarefas, subtarefas, conteúdo, networking, vagas, entrevistas e métricas.
--
-- IMPORTANTE: A senha do admin é gerada pelo script de instalação
-- (database/install.php) para usar password_hash() real. Este seed
-- cria todo o resto e prepara o usuário com um placeholder.
-- =====================================================================

USE rota_plena;

-- ---------------------------------------------------------------------
-- USERS — placeholder; install.php seta o hash real e o nome do .env
-- ---------------------------------------------------------------------
INSERT INTO users (name, email, password_hash, phone, timezone, theme, daily_goal, weekly_goal)
VALUES ('Aline Rosendo', 'aline@rotaplena.local', '__PLACEHOLDER__', '+5581992579809', 'America/Recife', 'light', 4, 20);

SET @uid := LAST_INSERT_ID();

INSERT INTO notification_settings (user_id, phone_recipient, daily_reminder_time, simulated_mode)
VALUES (@uid, '+5581992579809', '07:30:00', 1);

-- ---------------------------------------------------------------------
-- TASK CATEGORIES
-- ---------------------------------------------------------------------
INSERT INTO task_categories (slug, name, color, icon, sort_order) VALUES
('linkedin',      'LinkedIn',                       '#0a66c2', 'linkedin',  1),
('resume',        'Currículo',                      '#1e3a8a', 'document',  2),
('highlights',    'Destaques do perfil',            '#1d4ed8', 'star',      3),
('services',      'Página de serviços',             '#6366f1', 'briefcase', 4),
('education',     'Formação e certificações',       '#0d9488', 'mortarboard', 5),
('experience',    'Experiências profissionais',     '#0f766e', 'work',      6),
('seo',           'SEO / indexação',                '#0891b2', 'search',    7),
('networking',    'Networking',                     '#9333ea', 'people',    8),
('content',       'Conteúdo',                       '#c2410c', 'pencil',    9),
('strategic_comments','Comentários estratégicos',   '#b45309', 'chat',      10),
('jobs',          'Vagas e candidaturas',           '#16a34a', 'target',    11),
('interviews',    'Preparação para entrevistas',    '#7c3aed', 'mic',       12),
('metrics',       'Métricas',                       '#475569', 'chart',     13),
('study',         'Estudo / preparação',            '#0ea5e9', 'book',      14);

-- ---------------------------------------------------------------------
-- ROADMAP PHASES — 30 / 60 / 90 dias (datas relativas a hoje)
-- ---------------------------------------------------------------------
INSERT INTO roadmap_phases (user_id, slug, title, subtitle, description, start_day, end_day, start_date, end_date, sort_order) VALUES
(@uid, 'phase_30', 'Primeiros 30 dias', 'Fundação: perfil, currículo e posicionamento',
 'Reposicionar o LinkedIn, ajustar currículo, completar formações visíveis, despublicar a página de serviços, instalar a tese de transição em todos os pontos de contato.',
 1, 30, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1),

(@uid, 'phase_60', 'Dias 31 a 60', 'Ativação: conteúdo, networking e visibilidade',
 'Acelerar publicações, comentários estratégicos, conexões qualificadas e mensagens. Subir aparições em busca, visualizações de perfil e seguidores.',
 31, 60, DATE_ADD(CURDATE(), INTERVAL 31 DAY), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 2),

(@uid, 'phase_90', 'Dias 61 a 90', 'Conversão: candidaturas, entrevistas e métricas',
 'Aplicar para vagas aderentes, conduzir conversas com recrutadores, preparar respostas para objeções, mensurar evolução e ajustar pitch.',
 61, 90, DATE_ADD(CURDATE(), INTERVAL 61 DAY), DATE_ADD(CURDATE(), INTERVAL 90 DAY), 3);

SET @p30 := (SELECT id FROM roadmap_phases WHERE user_id=@uid AND slug='phase_30');
SET @p60 := (SELECT id FROM roadmap_phases WHERE user_id=@uid AND slug='phase_60');
SET @p90 := (SELECT id FROM roadmap_phases WHERE user_id=@uid AND slug='phase_90');

-- ---------------------------------------------------------------------
-- OBJECTIVES (estratégicos)
-- ---------------------------------------------------------------------
INSERT INTO objectives (user_id, title, description, why_matters, priority, success_indicators, due_date, sort_order, icon) VALUES
(@uid, 'Reposicionar o LinkedIn',
 'Reescrever headline, Sobre, experiências, competências e destaques para refletir a tese de transição para Gestão de Projetos de TI, PMO e Governança.',
 'O LinkedIn é o canal mais usado por recrutadores e hunters. Hoje o perfil está mais fraco que o currículo — corrigir isso é a maior alavanca de curto prazo.',
 'urgent',
 'Headline atualizado; Sobre reescrito; 5 destaques estratégicos; experiências reescritas; 15+ competências priorizadas.',
 DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1, 'linkedin'),

(@uid, 'Ajustar currículo (PMO/TI e Governança/TD)',
 'Manter duas versões: PMO/TI e Governança/Transformação Digital. Cada versão com headline, resumo e bullets adaptados.',
 'Recrutador decide em 7 segundos. Currículo segmentado aumenta drasticamente a taxa de triagem.',
 'high',
 '2 versões finalizadas; bullets revisados; histórico de TI explícito (HORUS, SIES, SEI, PEC).',
 DATE_ADD(CURDATE(), INTERVAL 21 DAY), 2, 'document'),

(@uid, 'Melhorar encontrabilidade por recrutadores',
 'Distribuir palavras-chave PT/EN em headline, Sobre, experiências, formação e competências. Ativar sinal “open to work” privado para recrutadores.',
 'O Recruiter do LinkedIn busca termos em múltiplas seções. Encontrabilidade > volume de posts no início.',
 'high',
 '+30 aparições em busca em 30 dias; +20 visualizações de perfil em 30 dias.',
 DATE_ADD(CURDATE(), INTERVAL 30 DAY), 3, 'search'),

(@uid, 'Criar rotina de conteúdo (2 posts/semana)',
 'Calendário editorial de 12 semanas com pilares: storytelling, técnico, gestão pública→TI, autoridade.',
 'Conteúdo cria reputação algorítmica e abre portas que candidatura sozinha não abre.',
 'high',
 '24 posts publicados em 12 semanas; pelo menos 1 post viralizando entre recrutadores.',
 DATE_ADD(CURDATE(), INTERVAL 84 DAY), 4, 'pencil'),

(@uid, 'Fazer networking estratégico',
 'Seguir, conectar, comentar e enviar mensagens personalizadas para recrutadores, gestores e lideranças-alvo.',
 'A maioria das vagas de PMO/TI passa por indicação ou recrutador ativo antes de aparecer em portais.',
 'high',
 '100 conexões qualificadas em 30 dias; 10 conversas reais com recrutadores em 60 dias.',
 DATE_ADD(CURDATE(), INTERVAL 60 DAY), 5, 'people'),

(@uid, 'Aplicar para vagas aderentes',
 'Mapear 30 vagas/mês, adaptar currículo por vaga, registrar candidatura e próxima ação.',
 'Volume com qualidade gera entrevistas. Sem registro, perde-se o controle de follow-ups.',
 'high',
 '20+ candidaturas qualificadas/mês; 5+ entrevistas até dia 90.',
 DATE_ADD(CURDATE(), INTERVAL 90 DAY), 6, 'target'),

(@uid, 'Preparar narrativa para entrevistas',
 'Tratar as 5 objeções previstas, escrever respostas pessoais, listar evidências e ensaiar pitch.',
 'Recrutador testará a coerência da transição. Resposta pronta para objeção é fator decisivo.',
 'medium',
 '5 objeções com pitch finalizado; pitch de 60s decorado; evidências consolidadas.',
 DATE_ADD(CURDATE(), INTERVAL 75 DAY), 7, 'mic'),

(@uid, 'Acompanhar métricas de evolução',
 'Registrar semanalmente impressões, visualizações de perfil, aparições em busca, seguidores e atividades.',
 'O que não se mede não melhora. Métricas mostram onde investir mais ou redistribuir esforço.',
 'medium',
 'Snapshot semanal de métricas; gráfico de evolução em 90 dias.',
 DATE_ADD(CURDATE(), INTERVAL 90 DAY), 8, 'chart');

-- Map objectives to vars
SET @o_linkedin := (SELECT id FROM objectives WHERE user_id=@uid AND title LIKE 'Reposicionar o LinkedIn');
SET @o_resume   := (SELECT id FROM objectives WHERE user_id=@uid AND title LIKE 'Ajustar currículo%');
SET @o_seo      := (SELECT id FROM objectives WHERE user_id=@uid AND title LIKE 'Melhorar encontrabilidade%');
SET @o_content  := (SELECT id FROM objectives WHERE user_id=@uid AND title LIKE 'Criar rotina de conteúdo%');
SET @o_network  := (SELECT id FROM objectives WHERE user_id=@uid AND title LIKE 'Fazer networking%');
SET @o_jobs     := (SELECT id FROM objectives WHERE user_id=@uid AND title LIKE 'Aplicar para vagas%');
SET @o_interview:= (SELECT id FROM objectives WHERE user_id=@uid AND title LIKE 'Preparar narrativa%');
SET @o_metrics  := (SELECT id FROM objectives WHERE user_id=@uid AND title LIKE 'Acompanhar métricas%');

-- categories vars
SET @c_linkedin := (SELECT id FROM task_categories WHERE slug='linkedin');
SET @c_resume   := (SELECT id FROM task_categories WHERE slug='resume');
SET @c_highlights := (SELECT id FROM task_categories WHERE slug='highlights');
SET @c_services := (SELECT id FROM task_categories WHERE slug='services');
SET @c_edu      := (SELECT id FROM task_categories WHERE slug='education');
SET @c_exp      := (SELECT id FROM task_categories WHERE slug='experience');
SET @c_seo      := (SELECT id FROM task_categories WHERE slug='seo');
SET @c_network  := (SELECT id FROM task_categories WHERE slug='networking');
SET @c_content  := (SELECT id FROM task_categories WHERE slug='content');
SET @c_comm     := (SELECT id FROM task_categories WHERE slug='strategic_comments');
SET @c_jobs     := (SELECT id FROM task_categories WHERE slug='jobs');
SET @c_inter    := (SELECT id FROM task_categories WHERE slug='interviews');
SET @c_metrics  := (SELECT id FROM task_categories WHERE slug='metrics');

-- ---------------------------------------------------------------------
-- TASKS — FASE 30 DIAS (fundação)
-- ---------------------------------------------------------------------
INSERT INTO tasks (user_id, objective_id, phase_id, category_id, title, description, why_matters, priority, suggested_date, due_date, is_daily_goal, sort_order) VALUES
-- LinkedIn — headline + sobre + identidade
(@uid, @o_linkedin, @p30, @c_linkedin,
 'Aplicar novo headline no LinkedIn',
 'Substituir o headline atual pela opção estratégica: "Gestão de Projetos de TI e Transformação Digital | PMO, Governança e Melhoria Contínua | Negócio ↔ Tecnologia".',
 'Define em 2 segundos para que tipo de vaga você quer ser encontrada. Maior alavanca de SEO do perfil.',
 'urgent', CURDATE(), CURDATE(), 1, 10),

(@uid, @o_linkedin, @p30, @c_linkedin,
 'Reescrever a seção "Sobre" do LinkedIn',
 'Aplicar o texto completo da seção Sobre (gerado a partir do plano) com a tese de transição, experiência com HORUS/SIES/SEI/PEC, formação recente e foco profissional.',
 'A seção Sobre é a única narrativa contínua do perfil. Hoje está curta e genérica — perde a tese.',
 'urgent', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 DAY), 1, 11),

(@uid, @o_linkedin, @p30, @c_exp,
 'Reescrever experiência ELRD (Coordenadora de Serviço)',
 'Aplicar título "Coordenadora de Serviço | Governança Operacional, Processos e Melhoria Contínua" e 5 bullets sobre rituais, processos, riscos, indicadores e articulação.',
 'Espelha o currículo no LinkedIn e instala vocabulário de PMO.',
 'high', DATE_ADD(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY), 0, 12),

(@uid, @o_linkedin, @p30, @c_exp,
 'Reescrever experiência Prefeitura (Analista de Suporte Técnico, PNI)',
 'Título "Analista de Suporte Técnico | Processos, Sistemas de Informação e Articulação Operação–Tecnologia" + bullets sobre HORUS, SIES, SEI e PEC.',
 'É o elo mais forte com TI. Precisa ficar muito bem lapidado — é o que mitiga a objeção "nunca trabalhou em TI".',
 'urgent', DATE_ADD(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 4 DAY), 0, 13),

(@uid, @o_linkedin, @p30, @c_exp,
 'Reescrever experiência Responsável Técnica da Rede de Frio',
 'Aplicar bullets sobre operação crítica, controles, indicadores de perdas, padronização e articulação.',
 'Prova gestão de risco e operação crítica — competências altamente transferíveis para projetos.',
 'high', DATE_ADD(CURDATE(), INTERVAL 4 DAY), DATE_ADD(CURDATE(), INTERVAL 5 DAY), 0, 14),

(@uid, @o_linkedin, @p30, @c_exp,
 'Reescrever experiência Coletivo Pindorama',
 'Mudar título atual para "Cofundadora | Gestão de Portfólio, Projetos e Operações" e reescrever bullets para reforçar portfólio.',
 'Hoje o cargo atual está muito amplo. Reescrita transforma ruído em prova de gestão de portfólio.',
 'high', DATE_ADD(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 6 DAY), 0, 15),

-- Destaques e serviços
(@uid, @o_linkedin, @p30, @c_highlights,
 'Limpar Destaques antigos do LinkedIn',
 'Remover o destaque sobre UPE 2017 e qualquer item que não converse com o alvo atual.',
 'A seção Destaques precisa virar vitrine estratégica — não gaveta de posts antigos.',
 'high', DATE_ADD(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 0, 16),

(@uid, @o_linkedin, @p30, @c_highlights,
 'Adicionar 5 Destaques estratégicos',
 'Criar destaques: 1) Currículo PDF; 2) Post de reposicionamento; 3) Miniportfólio (4 casos); 4) Formação estratégica; 5) Post de autoridade (gestão pública → tecnologia).',
 'Vitrine curada do que importa para o alvo. Recrutador vê em 1 scroll.',
 'high', DATE_ADD(CURDATE(), INTERVAL 6 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 0, 17),

(@uid, @o_linkedin, @p30, @c_services,
 'Despublicar Página de Serviços do LinkedIn',
 'Durante a fase ativa de busca por vaga em TI, despublicar a página de serviços para evitar conflito de sinal (candidata vs. consultora).',
 'A Service Page hoje mistura PMO + SST + GRO/PGR e dispersa o objetivo. Recrutador lê como "vende consultoria".',
 'high', DATE_ADD(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 0, 18),

-- Formações e competências
(@uid, @o_linkedin, @p30, @c_edu,
 'Adicionar Gestão Ágil / Agile Expert ao LinkedIn',
 'Cadastrar a formação que está no currículo mas não aparece no perfil.',
 'Reduz a inconsistência currículo ↔ LinkedIn — é uma formação central para a tese.',
 'high', DATE_ADD(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY), 0, 19),

(@uid, @o_linkedin, @p30, @c_edu,
 'Adicionar Product Management ao LinkedIn',
 'Cadastrar a formação ausente do perfil.',
 'Mesmo motivo: alinhar currículo ↔ LinkedIn e reforçar repertório de produto digital.',
 'high', DATE_ADD(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY), 0, 20),

(@uid, @o_linkedin, @p30, @c_linkedin,
 'Priorizar 15 competências estratégicas',
 'Ordenar competências do perfil para que as 15 principais sejam: Gestão de Projetos de TI, PMO, Governança, Portfólio, Transformação Digital, Processos, Melhoria Contínua, Riscos, Indicadores, Stakeholders, Agile Project Management, Scrum, Planejamento Estratégico, Business-IT Alignment, Liderança.',
 'O Recruiter captura competências em todo o perfil. Ordem importa.',
 'high', DATE_ADD(CURDATE(), INTERVAL 4 DAY), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 0, 21),

(@uid, @o_seo, @p30, @c_seo,
 'Ativar sinal "Open to Work" privado para recrutadores',
 'No LinkedIn, ativar a opção "Open to Work" visível apenas para recrutadores, listando os cargos-alvo.',
 'Dobrar/triplicar aparições em busca do Recruiter sem mudar o perfil público.',
 'urgent', CURDATE(), CURDATE(), 1, 22),

(@uid, @o_seo, @p30, @c_seo,
 'Configurar preferências de candidatura no LinkedIn',
 'Listar cargos: Analista de Projetos de TI Pleno, Analista de PMO Pleno, Especialista de Governança, Analista de Portfólio, Coordenadora de Projetos Digitais, Analista de Transformação Digital.',
 'Os filtros do LinkedIn batem com esses títulos — alinhar aumenta match score.',
 'high', DATE_ADD(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 0, 23),

-- Currículo
(@uid, @o_resume, @p30, @c_resume,
 'Finalizar versão de currículo PMO/TI',
 'Título profissional, resumo e bullets focados em Gestão de Projetos de TI, PMO, Governança e Portfólio.',
 'Cada vaga PMO/TI vai usar esta versão como base.',
 'urgent', DATE_ADD(CURDATE(), INTERVAL 7 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 0, 24),

(@uid, @o_resume, @p30, @c_resume,
 'Finalizar versão de currículo Governança/Transformação Digital',
 'Mesma trajetória, mas com ênfase em processos, governança, melhoria contínua e transformação organizacional.',
 'Trilha secundária; abre setores fora de tech puro (consultoria, setor público, healthtech).',
 'high', DATE_ADD(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 0, 25),

(@uid, @o_resume, @p30, @c_resume,
 'Revisar currículo para destacar HORUS, SIES, SEI e PEC',
 'Garantir que sistemas de informação apareçam com destaque no bloco da Prefeitura.',
 'Esse trecho é o elo mais valioso da transição — precisa ser inequívoco.',
 'urgent', DATE_ADD(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY), 0, 26),

-- Conteúdo / posts
(@uid, @o_content, @p30, @c_content,
 'Publicar post de reposicionamento',
 'Post: "Minha transição para Gestão de Projetos de TI não começou do zero" — narrar como gestão de operação crítica se converte em gestão de projetos.',
 'Marco simbólico: comunica a transição. Vira destaque do perfil.',
 'high', DATE_ADD(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 1, 27),

(@uid, @o_content, @p30, @c_content,
 'Montar calendário editorial de 12 semanas',
 'Definir 24 ideias de post (2/semana) distribuídas entre pilares: storytelling, técnico, gestão pública→TI, autoridade.',
 'Sem calendário, conteúdo vira reativo. Calendário garante constância de 90 dias.',
 'high', DATE_ADD(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 5 DAY), 0, 28),

-- Networking — primeiros movimentos
(@uid, @o_network, @p30, @c_network,
 'Mapear 30 recrutadores de tecnologia',
 'Usar as buscas booleanas (ver painel Networking) — 10 Recife/PE, 10 Brasil remoto, 10 setores-alvo (govtech/healthtech).',
 'Sem lista, comentário e mensagem viram ruído. Lista bem feita = base de operações.',
 'high', DATE_ADD(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 4 DAY), 0, 29),

(@uid, @o_network, @p30, @c_network,
 'Atingir meta semanal: 25 follows + 15 conexões + 12 comentários + 3 mensagens',
 'Distribuição: Seg 5 conexões, Ter comentários, Qua mensagens, Qui follows, Sex revisão.',
 'É a meta semanal central. Repetir 4x = base sólida de visibilidade.',
 'high', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 0, 30);

-- ---------------------------------------------------------------------
-- TASKS — FASE 60 DIAS (ativação)
-- ---------------------------------------------------------------------
INSERT INTO tasks (user_id, objective_id, phase_id, category_id, title, description, why_matters, priority, suggested_date, due_date, sort_order) VALUES
(@uid, @o_content, @p60, @c_content,
 'Publicar 8 posts (semanas 5–8)',
 '2 storytelling + 2 técnicos + 2 gestão pública→TI + 2 autoridade.',
 'Meio do plano é onde a constância vira reputação algorítmica.',
 'high', DATE_ADD(CURDATE(), INTERVAL 30 DAY), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 40),

(@uid, @o_content, @p60, @c_comm,
 'Manter 12 comentários estratégicos/semana',
 'Comentar em posts de recrutadores, gestores de TI e lideranças de transformação digital, sempre agregando perspectiva de gestão.',
 'Comentário em post de recrutador tem mais ROI que post próprio quando o perfil ainda é pequeno.',
 'high', DATE_ADD(CURDATE(), INTERVAL 30 DAY), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 41),

(@uid, @o_network, @p60, @c_network,
 'Enviar 3–5 mensagens pós-conexão/semana',
 'Após conexão aceita, enviar mensagem curta personalizada citando algo do perfil/post da pessoa.',
 'Conexão sem mensagem é número. Mensagem transforma número em conversa.',
 'high', DATE_ADD(CURDATE(), INTERVAL 30 DAY), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 42),

(@uid, @o_seo, @p60, @c_metrics,
 'Snapshot semanal de métricas LinkedIn',
 'Lançar manualmente: impressões 7d, visualizações de perfil 90d, aparições em busca, seguidores, posts, comentários.',
 'Sem medir, não dá pra ajustar. Snapshot semanal já basta.',
 'medium', DATE_ADD(CURDATE(), INTERVAL 30 DAY), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 43),

(@uid, @o_jobs, @p60, @c_jobs,
 'Começar candidaturas qualificadas (5/semana)',
 'Adaptar currículo por vaga, registrar candidatura no painel Vagas, planejar próxima ação.',
 'A partir de 30 dias o perfil já está pronto — é hora de converter visibilidade em entrevista.',
 'high', DATE_ADD(CURDATE(), INTERVAL 30 DAY), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 44);

-- ---------------------------------------------------------------------
-- TASKS — FASE 90 DIAS (conversão)
-- ---------------------------------------------------------------------
INSERT INTO tasks (user_id, objective_id, phase_id, category_id, title, description, why_matters, priority, suggested_date, due_date, sort_order) VALUES
(@uid, @o_jobs, @p90, @c_jobs,
 'Intensificar candidaturas (até 20/mês)',
 'Volume com qualidade. Priorizar vagas pleno em PMO/TI e governança/TD.',
 'Lei dos grandes números aplicada com critério: entrevistas saem do volume qualificado.',
 'urgent', DATE_ADD(CURDATE(), INTERVAL 60 DAY), DATE_ADD(CURDATE(), INTERVAL 90 DAY), 50),

(@uid, @o_interview, @p90, @c_inter,
 'Treinar pitch de 60 segundos',
 'Decorar e ensaiar o pitch: gestão complexa + interface com sistemas + formação recente + foco em PMO/TI.',
 'Em entrevista, os primeiros 60 segundos definem a percepção.',
 'high', DATE_ADD(CURDATE(), INTERVAL 60 DAY), DATE_ADD(CURDATE(), INTERVAL 70 DAY), 51),

(@uid, @o_interview, @p90, @c_inter,
 'Preparar respostas para as 5 objeções',
 'Ver painel Entrevistas — escrever resposta pessoal e evidência para cada uma.',
 'Recrutador testa coerência da transição. Resposta pronta é fator decisivo.',
 'urgent', DATE_ADD(CURDATE(), INTERVAL 60 DAY), DATE_ADD(CURDATE(), INTERVAL 75 DAY), 52),

(@uid, @o_metrics, @p90, @c_metrics,
 'Revisão de 90 dias',
 'Comparar snapshots: o que evoluiu, o que não, e onde investir mais.',
 'Sem revisão, plano vira hábito sem direção.',
 'high', DATE_ADD(CURDATE(), INTERVAL 87 DAY), DATE_ADD(CURDATE(), INTERVAL 90 DAY), 53);

-- ---------------------------------------------------------------------
-- SUBTASKS (alguns destaques)
-- ---------------------------------------------------------------------
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Copiar texto da seção Sobre do painel LinkedIn', 1 FROM tasks WHERE user_id=@uid AND title='Reescrever a seção "Sobre" do LinkedIn';
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Colar no LinkedIn, revisar quebras de linha', 2 FROM tasks WHERE user_id=@uid AND title='Reescrever a seção "Sobre" do LinkedIn';
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Marcar como aplicado no painel LinkedIn', 3 FROM tasks WHERE user_id=@uid AND title='Reescrever a seção "Sobre" do LinkedIn';

INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Identificar 10 recrutadores Recife/PE', 1 FROM tasks WHERE user_id=@uid AND title='Mapear 30 recrutadores de tecnologia';
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Identificar 10 recrutadores Brasil remoto', 2 FROM tasks WHERE user_id=@uid AND title='Mapear 30 recrutadores de tecnologia';
INSERT INTO subtasks (task_id, title, sort_order)
SELECT id, 'Identificar 10 recrutadores govtech/healthtech', 3 FROM tasks WHERE user_id=@uid AND title='Mapear 30 recrutadores de tecnologia';

-- ---------------------------------------------------------------------
-- RECURRING GOALS (metas semanais)
-- ---------------------------------------------------------------------
INSERT INTO recurring_goals (user_id, slug, label, category_slug, target_per_week, icon, color) VALUES
(@uid, 'posts_week',       'Publicar 2 posts por semana',          'content',     2, 'pencil', '#c2410c'),
(@uid, 'comments_week',    'Comentários estratégicos',             'strategic_comments', 12, 'chat', '#b45309'),
(@uid, 'follows_week',     'Seguir 25 perfis estratégicos',        'networking',  25, 'people', '#9333ea'),
(@uid, 'connections_week', 'Enviar 15 conexões qualificadas',      'networking',  15, 'people', '#7c3aed'),
(@uid, 'messages_week',    'Mensagens pós-conexão (3–5)',          'networking',   4, 'chat',   '#a21caf'),
(@uid, 'applications_week','Candidaturas qualificadas',            'jobs',         5, 'target', '#16a34a'),
(@uid, 'metrics_week',     'Revisar métricas do LinkedIn',         'metrics',      1, 'chart',  '#475569'),
(@uid, 'evidence_week',    'Atualizar evidências / miniportfólio', 'highlights',   1, 'star',   '#1d4ed8'),
(@uid, 'review_plan_week', 'Revisar evolução do plano',            'metrics',      1, 'chart',  '#0f766e');

-- ---------------------------------------------------------------------
-- LINKEDIN BLOCKS (recomendações prontas para copiar)
-- ---------------------------------------------------------------------
INSERT INTO linkedin_blocks (user_id, block_type, title, suggested_text, sort_order) VALUES
(@uid, 'headline', 'Headline — Opção 1 (conservadora)',
 'Gestão de Projetos de TI | PMO | Governança, Processos e Indicadores | Liderança de Times', 1),
(@uid, 'headline', 'Headline — Opção 2 (estratégica) [RECOMENDADA]',
 'Gestão de Projetos de TI e Transformação Digital | PMO, Governança e Melhoria Contínua | Negócio ↔ Tecnologia', 2),
(@uid, 'headline', 'Headline — Opção 3 (orientada a busca)',
 'PMO | IT Project Management | Gestão de Projetos de TI | Agile, Scrum, Governança, Portfólio, Riscos e Stakeholders', 3),

(@uid, 'about', 'Seção "Sobre" — texto completo',
 'Atuo na interseção entre gestão, processos, governança e tecnologia, com 10 anos de experiência liderando operações complexas, equipes multidisciplinares e rotinas de execução que exigem previsibilidade, articulação entre áreas e tomada de decisão orientada por dados.\n\nAo longo da minha trajetória, estruturei fluxos de trabalho, padronizei processos, acompanhei riscos e indicadores, conduzi rituais de planejamento e monitoramento, e apoiei equipes na transformação de prioridades em entregas concretas.\n\nMinha transição para Gestão de Projetos de TI, PMO e Transformação Digital nasce dessa experiência prática. Na Prefeitura do Recife, atuei em interface com demandas de tecnologia e implantação de sistemas de informação como HORUS, SIES, SEI e PEC, funcionando como ponte entre operação, negócio e uso efetivo das soluções.\n\nTenho formação recente em Gestão de Projetos de TI, Gestão Ágil, Product Management e Engenharia e Arquitetura de Dados, ampliando meu repertório para atuar em ambientes que demandam coordenação de projetos, governança de portfólio, melhoria contínua, gestão de stakeholders, indicadores e alinhamento entre negócio e tecnologia.\n\nMeu foco profissional está em oportunidades relacionadas a Projetos de TI, PMO, Governança, Processos Digitais, Gestão Ágil e Transformação Digital, especialmente em contextos que valorizem execução consistente, visão sistêmica e capacidade de conectar pessoas, processos e resultados.', 10),

(@uid, 'experience', 'ELRD — Coordenadora de Serviço (título sugerido)',
 'Coordenadora de Serviço | Governança Operacional, Processos e Melhoria Contínua\n\n• Condução de rotinas de planejamento, alinhamentos de execução, revisões e retrospectivas, ampliando visibilidade, cadência e previsibilidade das entregas.\n• Estruturação de processos de trabalho, POPs, checklists e fluxos operacionais, fortalecendo governança leve e redução de retrabalho.\n• Gestão de riscos, impedimentos e planos de ação, com acompanhamento de prioridades, responsáveis e status de execução.\n• Uso de indicadores de performance, qualidade, prazos e produtividade para apoiar decisões, ajustes de capacidade e evolução do time.\n• Articulação entre diferentes atores institucionais para garantir alinhamento, priorização e sustentação das ações.', 20),

(@uid, 'experience', 'Prefeitura do Recife — Analista de Suporte Técnico, PNI',
 'Analista de Suporte Técnico | Processos, Sistemas de Informação e Articulação Operação–Tecnologia\n\n• Apoio ao planejamento, monitoramento e governança de ações estratégicas, garantindo alinhamento entre áreas e acompanhamento de entregas.\n• Atuação na interface entre operação, usuários e demandas de tecnologia durante a implantação e uso de sistemas como HORUS, SIES, SEI e PEC.\n• Tradução de necessidades operacionais em fluxos, orientações de uso, capacitações e acompanhamento de adesão aos sistemas.\n• Condução de alinhamentos e treinamentos com equipes, fortalecendo padronização, qualidade do uso e sustentação das rotinas.\n• Monitoramento de indicadores e gargalos operacionais para apoiar melhoria contínua e maior eficiência dos processos.', 21),

(@uid, 'experience', 'Prefeitura do Recife — Responsável Técnica da Rede de Frio',
 '• Coordenação de operação crítica com alto nível de responsabilidade, confiabilidade e conformidade.\n• Estruturação de rotinas de planejamento e acompanhamento para execução previsível e prevenção de falhas.\n• Implantação e sustentação de controles e indicadores de perdas, riscos, qualidade e performance.\n• Padronização de processos críticos e fortalecimento da tomada de decisão baseada em dados.\n• Articulação com múltiplos atores para priorização, resolução de problemas e continuidade operacional.', 22),

(@uid, 'experience', 'Coletivo Pindorama — Cofundadora (título sugerido)',
 'Cofundadora | Gestão de Portfólio, Projetos e Operações\n\n• Coordenação de iniciativas simultâneas em saúde, educação e economia criativa, estruturando planejamento, priorização e acompanhamento de entregas.\n• Organização de fluxos operacionais, responsabilidades, calendário de execução e comunicação entre frentes do ecossistema.\n• Desenvolvimento de processos de governança e acompanhamento de projetos em estágio de implantação e expansão.\n• Articulação com parceiros, fornecedores e equipes para transformar ideias em planos de ação e execução concreta.', 23),

(@uid, 'skills', 'Top 15 competências (ordem recomendada)',
 '1. Gestão de Projetos de TI\n2. PMO\n3. Governança de Projetos\n4. Gestão de Portfólio\n5. Transformação Digital\n6. Gestão de Processos\n7. Melhoria Contínua\n8. Gestão de Riscos\n9. Indicadores de Performance\n10. Gestão de Stakeholders\n11. Agile Project Management\n12. Scrum\n13. Planejamento Estratégico\n14. Business-IT Alignment\n15. Liderança de Times', 30),

(@uid, 'featured', 'Destaque 1 — Currículo estratégico',
 'PDF: Currículo | Gestão de Projetos de TI, PMO e Governança', 40),
(@uid, 'featured', 'Destaque 2 — Post de reposicionamento',
 '"Minha transição para Gestão de Projetos de TI não começou do zero." Post-marco que conecta operação crítica a gestão de projetos.', 41),
(@uid, 'featured', 'Destaque 3 — Miniportfólio (4 casos)',
 'PDF 1–2 páginas: (1) Interface operação ↔ tecnologia com HORUS/SIES/SEI/PEC; (2) Gestão de riscos e indicadores na Rede de Frio; (3) Padronização de fluxos e processos; (4) Governança e acompanhamento de equipes.', 42),
(@uid, 'featured', 'Destaque 4 — Formação estratégica',
 'Arte/post reunindo: Pós em Gestão de Projetos de TI, Gestão Ágil/Agile Expert, Product Management e Engenharia & Arquitetura de Dados.', 43),
(@uid, 'featured', 'Destaque 5 — Conteúdo de autoridade',
 'Post: "O que a gestão pública me ensinou sobre projetos, prioridade e execução — e por que isso importa em tecnologia."', 44),

(@uid, 'services', 'Página de Serviços — recomendação: DESPUBLICAR durante a busca',
 'Motivo: hoje a página mistura PMO + SST + GRO/PGR e cria conflito de sinal (candidata vs. consultora). Despublicar reduz dispersão. Reativar só se decidir manter duplo posicionamento explícito.', 50);

-- Boolean searches (LinkedIn) salvas como snippets
INSERT INTO content_snippets (user_id, kind, title, body, sort_order) VALUES
(@uid, 'boolean_search', 'Recrutadores — Recife / Pernambuco',
 '("Tech Recruiter" OR "IT Recruiter" OR "Recrutador de Tecnologia") AND (Recife OR Pernambuco)', 1),
(@uid, 'boolean_search', 'Talent Acquisition de TI — PE',
 '("Talent Acquisition" AND Tecnologia) AND (Recife OR Pernambuco)', 2),
(@uid, 'boolean_search', 'Headhunters TI — PE',
 '("Headhunter" OR "Executive Search") AND (TI OR Tecnologia) AND Pernambuco', 3),
(@uid, 'boolean_search', 'Recrutadores Brasil remoto',
 '("Tech Recruiter" OR "IT Recruiter") AND Brasil', 4),
(@uid, 'boolean_search', 'TA + remoto',
 '("Talent Acquisition" OR Recruiter) AND (Tecnologia OR TI) AND remoto', 5),
(@uid, 'boolean_search', 'Recrutadores de PMO',
 '("Recrutadora" OR "Recrutador") AND ("PMO" OR "Projetos de TI")', 6),
(@uid, 'boolean_search', 'Gerentes de Projetos de TI — BR',
 '("Gerente de Projetos de TI" OR "IT Project Manager") AND Brasil', 7),
(@uid, 'boolean_search', 'PMO Managers — BR',
 '("PMO Manager" OR "Gerente de PMO") AND Brasil', 8),
(@uid, 'boolean_search', 'Head de Transformação Digital',
 '("Head de Transformação Digital" OR "Digital Transformation Lead") AND Brasil', 9),
(@uid, 'boolean_search', 'Governança de Projetos',
 '("Gerente de Governança" OR "Project Governance") AND Tecnologia', 10),
(@uid, 'boolean_search', 'Govtech / Healthtech',
 '("PMO" OR "Projetos de TI") AND (govtech OR healthtech)', 11),
(@uid, 'boolean_search', 'TD em saúde e setor público',
 '("Transformação Digital" OR "Digital Transformation") AND (saúde OR governo OR setor público)', 12),
(@uid, 'boolean_search', 'Vagas postadas por recrutadores',
 '("vaga" AND "PMO") AND Recruiter', 13),
(@uid, 'boolean_search', 'Estamos contratando — Projetos de TI',
 '("estamos contratando" AND "projetos de TI")', 14);

-- Mensagens prontas
INSERT INTO content_snippets (user_id, kind, title, body, sort_order) VALUES
(@uid, 'message', 'Pedido de conexão — recrutador(a)',
 'Olá, [NOME]. Acompanho seu trabalho com vagas em [TI/PMO]. Estou em transição para Gestão de Projetos de TI, com 10 anos de experiência em operações complexas, processos e governança, e adoraria me conectar para ficar próxima das oportunidades que você mapeia.', 1),
(@uid, 'message', 'Mensagem pós-conexão — recrutador(a)',
 'Obrigada pela conexão, [NOME]! Caso surja alguma vaga pleno em PMO, projetos de TI, governança ou transformação digital — presencial em Recife/PE ou remoto — fico feliz em conversar. Compartilho rapidamente meu foco: gestão de projetos, processos e governança, com experiência prática em interface operação↔TI (HORUS, SIES, SEI, PEC) e formação recente em Gestão de Projetos de TI, Gestão Ágil e Product Management.', 2),
(@uid, 'message', 'Mensagem para gestor(a) de TI / PMO Manager',
 'Olá, [NOME]. Acompanho seus posts sobre [TEMA] e venho aprendendo bastante com a perspectiva que você compartilha. Estou em transição para Gestão de Projetos de TI, com bagagem em operação crítica, processos e governança no setor público, e ficaria honrada de me conectar. Se um dia fizer sentido trocar uma ideia, será um prazer.', 3),
(@uid, 'comment', 'Comentário em post de recrutador (vaga PMO)',
 'Excelente recorte de vaga, [NOME]. Em ambientes onde a operação é crítica, PMO ganha valor especialmente em três pontos: cadência de rituais, indicadores acionáveis e governança leve de stakeholders. Compartilho o post — pode ajudar a rede.', 4),
(@uid, 'comment', 'Comentário em post sobre gestão ágil',
 'Concordo, [NOME]. Mais do que cerimônia, ágil pra mim é cadência + clareza de prioridade + remoção rápida de impedimentos. Em operações onde liderei (saúde, Rede de Frio, política pública), o que sustentou os resultados foi exatamente esse trio aplicado com pragmatismo.', 5),
(@uid, 'comment', 'Comentário em post sobre transformação digital',
 'Tem um ponto que sempre volto: TD começa pela adoção. A melhor tecnologia falha sem fluxos, capacitação e indicadores de uso. Quando coordenei a implantação de sistemas como HORUS, SIES e SEI, ficou claro que governança da adoção é tão crítica quanto a escolha da ferramenta.', 6),
(@uid, 'hook', 'Gancho — gestão pública → TI',
 'O que ninguém te conta sobre quem migra da gestão pública para TI...', 1),
(@uid, 'hook', 'Gancho — operação crítica',
 'Coordenei uma Rede de Frio. Eis o que aprendi sobre gestão de risco — e por que isso importa em projetos de TI.', 2),
(@uid, 'hook', 'Gancho — adoção de sistemas',
 'A tecnologia mais cara do mundo falha quando ninguém usa direito. Falando do trabalho de quem cuida da adoção.', 3),
(@uid, 'hook', 'Gancho — PMO leve',
 'PMO não precisa ser burocracia. Te mostro 3 rituais que sustentam projetos sem travar o time.', 4),
(@uid, 'hook', 'Gancho — indicadores',
 '"O que não se mede não melhora" — clichê. Mas o que ninguém te conta é COMO escolher os 5 indicadores certos.', 5);

-- ---------------------------------------------------------------------
-- CONTENT POSTS — 24 ideias / 12 semanas
-- ---------------------------------------------------------------------
INSERT INTO content_posts (user_id, title, pillar, format, hook, suggested_week, status, sort_order) VALUES
(@uid, 'Minha transição para Gestão de Projetos de TI não começou do zero', 'storytelling', 'post', 'O que ninguém te conta sobre quem migra da gestão pública para TI...', 1, 'idea', 1),
(@uid, 'O que coordenar a Rede de Frio me ensinou sobre gestão de risco', 'storytelling', 'post', 'Coordenei uma Rede de Frio. Eis o que aprendi sobre gestão de risco — e por que isso importa em projetos de TI.', 1, 'idea', 2),
(@uid, '3 rituais de PMO que funcionam sem virar burocracia', 'técnico', 'carrossel', 'PMO não precisa ser burocracia. Te mostro 3 rituais que sustentam projetos sem travar o time.', 2, 'idea', 3),
(@uid, 'Adoção de sistemas: a parte mais subestimada da transformação digital', 'gestão pública→TI', 'post', 'A tecnologia mais cara do mundo falha quando ninguém usa direito.', 2, 'idea', 4),
(@uid, '5 indicadores essenciais para PMO de operação crítica', 'autoridade', 'carrossel', '"O que não se mede não melhora" — clichê. Mas o que ninguém te conta é COMO escolher os 5 indicadores certos.', 3, 'idea', 5),
(@uid, 'O que a gestão pública me ensinou sobre projetos, prioridade e execução', 'storytelling', 'post', 'Antes de pensar em metodologia ágil, eu já gerenciava risco diariamente. Veja como.', 3, 'idea', 6),
(@uid, 'HORUS, SIES, SEI, PEC: quando o gestor vira ponte entre operação e TI', 'gestão pública→TI', 'post', 'Você sabe o que essas 4 siglas têm a ver com governança de projetos?', 4, 'idea', 7),
(@uid, 'Stakeholder não é "parte interessada" — é fator de risco', 'técnico', 'carrossel', 'Repensei como mapear stakeholders depois de errar com um.', 4, 'idea', 8),
(@uid, 'Governança leve: 4 perguntas que substituem 10 reuniões', 'autoridade', 'carrossel', 'Você não precisa de comitê. Precisa de 4 perguntas certas.', 5, 'idea', 9),
(@uid, 'Por que aceitei estudar TI depois dos 30 (e por que era óbvio)', 'storytelling', 'post', 'Aos 30+, decidi voltar a estudar. Não foi corajoso — foi estratégico.', 5, 'idea', 10),
(@uid, 'A planilha de riscos que salvou uma operação crítica', 'técnico', 'post', 'Risco não evita acidente. Plano de mitigação, sim.', 6, 'idea', 11),
(@uid, 'Setor público forma os melhores PMOs que ninguém vê', 'gestão pública→TI', 'post', 'Tese controversa. Te conto o porquê.', 6, 'idea', 12),
(@uid, 'O dia em que entendi que processo não é inimigo da agilidade', 'autoridade', 'post', 'Toda equipe ágil que vi funcionar tinha processo. Só não tinha burocracia.', 7, 'idea', 13),
(@uid, '3 reuniões que você pode eliminar amanhã (e como)', 'técnico', 'carrossel', 'Sua próxima retro pode começar com isso aqui.', 7, 'idea', 14),
(@uid, 'Liderança técnica vs liderança de operação: o que tive que reaprender', 'storytelling', 'post', 'O time não muda. Você muda — e o time responde.', 8, 'idea', 15),
(@uid, 'Como medir adesão de um sistema (sem questionário chato)', 'técnico', 'carrossel', 'Medir uso é arte. Te mostro 4 indicadores fáceis.', 8, 'idea', 16),
(@uid, 'Transformação digital no setor público é diferente — e bom que seja', 'gestão pública→TI', 'post', 'Sim, é mais lento. Não, isso não é só ruim.', 9, 'idea', 17),
(@uid, 'POPs salvam projetos. Aqui está a estrutura que sempre uso.', 'técnico', 'carrossel', 'Procedimento operacional não é manual chato. É memória da equipe.', 9, 'idea', 18),
(@uid, 'Quando rejeitei uma certificação cara — e o que aprendi', 'autoridade', 'post', 'Certificação não substitui repertório. Mas em alguns casos, acelera muito.', 10, 'idea', 19),
(@uid, 'O ritual mais subestimado de PMO: a revisão semanal', 'autoridade', 'post', '20 minutos por semana mudaram a previsibilidade do meu time.', 10, 'idea', 20),
(@uid, 'Carreira em transição: o que aprendi pivotando aos 30+', 'storytelling', 'post', 'Transição não é zerar — é traduzir.', 11, 'idea', 21),
(@uid, 'Healthtech e govtech: por que faço sentido pra esses setores', 'gestão pública→TI', 'post', 'Compreender o domínio é metade do trabalho de PMO.', 11, 'idea', 22),
(@uid, 'Análise de dados básica pra PMO: 5 perguntas, 5 visualizações', 'técnico', 'carrossel', 'Você não precisa de Power BI avançado. Precisa de 5 perguntas certas.', 12, 'idea', 23),
(@uid, '90 dias de Rota Plena: o que mudou no meu LinkedIn (e na minha cabeça)', 'storytelling', 'post', 'Diário aberto de quem está mudando de carreira em público.', 12, 'idea', 24);

-- ---------------------------------------------------------------------
-- INTERVIEW OBJECTIONS — 5 do plano
-- ---------------------------------------------------------------------
INSERT INTO interview_objections (user_id, objection, why_arises, linkedin_fix, resume_fix, interview_reply, evidence, sort_order) VALUES
(@uid, 'Ela nunca trabalhou formalmente em TI',
 'Histórico não tem cargos com título "TI" — recrutador lê apenas títulos no scroll inicial.',
 'Destacar interface operação↔TI nos bullets das experiências; competências de PMO/TI no topo; headline explícito.',
 'Bullet sobre HORUS, SIES, SEI, PEC com clareza de papel (ponte operação↔TI); título profissional alinhado à vaga.',
 '"Atuei formalmente como ponte entre operação, usuários e demandas de tecnologia, conduzindo a adoção dos sistemas HORUS, SIES, SEI e PEC. Isso é trabalho de TI aplicado — tradução de necessidade em fluxo e sustentação do uso. Hoje complemento essa experiência com pós em Gestão de Projetos de TI, Gestão Ágil e Product Management."',
 'Documentos de capacitação, registros de uso dos sistemas, atas de reunião, formação recente.', 1),

(@uid, 'Experiência concentrada no setor público',
 'Recrutador de produto/tech assume baixa velocidade e baixo contato com práticas modernas.',
 'Conteúdo sobre processos, indicadores e adoção; comentários em posts de tech privado; visibilidade em govtech/healthtech.',
 'Bullets focados em resultados (cadência, redução de retrabalho, indicadores), não em atribuições estatutárias.',
 '"O setor público me forçou a operar com escassez, alta complexidade de stakeholders e zero margem para erro. Aprendi a entregar com governança leve e indicadores acionáveis — habilidades que se traduzem direto em ambiente privado, especialmente em govtech e healthtech."',
 'Métricas de operação, projetos concluídos com indicadores claros.', 2),

(@uid, 'Parece mais saúde do que tecnologia',
 'Formação em Enfermagem e cargos em saúde dominam a leitura visual.',
 'Headline e Sobre não mencionam saúde como identidade central; experiências reescritas com vocabulário de PMO.',
 'Título profissional alinhado à vaga; resumo focado em gestão; saúde fica no histórico, não no topo.',
 '"Saúde foi meu campo de prática, mas não é minha identidade profissional. O que eu fiz nesses ambientes foi gestão de operação crítica, governança de processos e implantação de sistemas. É essa bagagem que quero aplicar em PMO/TI."',
 'Carreira em coordenação e implantação, não em cuidado direto.', 3),

(@uid, 'Falta vivência em squads',
 'Vagas modernas esperam familiaridade com cerimônias de produto digital.',
 'Conteúdo sobre cerimônias, retrospectivas, kanban aplicado a operação; mostrar facilitação.',
 'Bullets explícitos: "condução de planejamento, revisões e retrospectivas" — em ELRD já aplica isso.',
 '"Conduzo rituais de planejamento, revisão e retrospectiva há anos, mesmo fora de squad formal. Tenho formação em Gestão Ágil e estou pronta para operar dentro da nomenclatura e cadência de um squad. O que muda é o vocabulário, não a competência."',
 'Rituais conduzidos, formação Agile Expert, leituras recentes.', 4),

(@uid, 'Nível pleno pode ser questionado',
 'Histórico fora de TI gera dúvida sobre senioridade técnica.',
 'Mostrar liderança de equipe, escopo gerenciado, indicadores e responsabilidade financeira/operacional nos bullets.',
 'Quantificar: tamanho do time, volume da operação, indicadores acompanhados.',
 '"Sou pleno em gestão — gerencio operação crítica, equipes multidisciplinares e indicadores há 10 anos. Em TI, sou junior em algumas ferramentas, mas pleno em raciocínio de gestão de projetos. Minha curva de aprendizado em tooling é rápida porque a base de gestão já está sólida."',
 'Tempo no cargo, tamanho do time, escopo gerenciado.', 5);

-- ---------------------------------------------------------------------
-- ACHIEVEMENTS (catálogo bloqueado — desbloqueia pelo uso)
-- ---------------------------------------------------------------------
INSERT INTO achievements (user_id, slug, title, description, icon) VALUES
(@uid, 'first_day',       'Primeiro dia concluído',        'Você concluiu a meta de hoje. Constância começa assim.',          'flag'),
(@uid, 'streak_7',        '7 dias de consistência',        'Uma semana inteira em movimento. Isso muda o algoritmo do hábito.','fire'),
(@uid, 'tasks_10',        '10 tarefas concluídas',          'Da estratégia para a execução: 10 tarefas riscadas.',              'check'),
(@uid, 'first_post',      'Primeiro post publicado',        'Você apareceu. Agora o algoritmo conhece sua voz.',                'megaphone'),
(@uid, 'networking_w1',   'Primeira semana de networking',  'Meta semanal de conexões cumprida. A rede começou a se mover.',    'people'),
(@uid, 'first_application','Primeira candidatura',          'Você converteu visibilidade em movimento concreto.',               'target'),
(@uid, 'plan_30',         '30 dias de plano em execução',   'Um mês inteiro de Rota Plena. A base está construída.',            'trophy');

-- ---------------------------------------------------------------------
-- METRICS — snapshot inicial (extraído do PDF para comparação futura)
-- ---------------------------------------------------------------------
INSERT INTO metrics_snapshots
 (user_id, snapshot_date, impressions_7d, profile_views_90d, search_appearances,
  followers, posts_count, comments_count, note)
VALUES
 (@uid, CURDATE(), 157, 16, 9, 102, 2, 4,
  'Snapshot inicial extraído do PDF. Baseline antes do reposicionamento.');

-- ---------------------------------------------------------------------
-- ACTIVITY LOG — evento de boas-vindas
-- ---------------------------------------------------------------------
INSERT INTO activity_log (user_id, kind, message)
VALUES (@uid, 'system', 'Plano Rota Plena carregado a partir do PDF estratégico.');
