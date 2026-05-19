<div class="page-header">
    <div>
        <h1 class="page-title">Painel</h1>
        <div class="page-subtitle"><?= e(motivational()) ?></div>
    </div>
    <div class="flex gap-12">
        <a href="/index.php?r=tasks" class="btn btn-ghost">Ver tarefas</a>
        <a href="/index.php?r=roadmap" class="btn">Plano 30/60/90</a>
    </div>
</div>

<!-- KPIs -->
<div class="grid grid-4 mb-24">
    <div class="kpi brand">
        <div class="label">Meta do dia</div>
        <div class="value"><?= (int)$dayPct ?>%</div>
        <div class="text-xs text-muted"><?= (int)$todayDone ?> de <?= (int)$todayTotal ?> tarefas</div>
        <div class="progress mt-8" data-progress="day"><div class="fill" style="width: <?= (int)$dayPct ?>%"></div></div>
    </div>
    <div class="kpi">
        <div class="label">Semana atual</div>
        <div class="value"><?= (int)$weekPct ?>%</div>
        <div class="text-xs text-muted"><?= (int)$weekDone ?>/<?= (int)$weekTotal ?> tarefas</div>
        <div class="progress mt-8"><div class="fill" style="width: <?= (int)$weekPct ?>%"></div></div>
    </div>
    <div class="kpi <?= $phasePct >= 50 ? '' : 'warning' ?>">
        <div class="label"><?= $phase ? e($phase['title']) : 'Ciclo atual' ?></div>
        <div class="value"><?= (int)$phasePct ?>%</div>
        <div class="text-xs text-muted"><?= (int)$phaseDone ?>/<?= (int)$phaseTotal ?> · até <?= e(fmt_date_br($phase['end_date'] ?? null)) ?></div>
        <div class="progress gold mt-8"><div class="fill" style="width: <?= (int)$phasePct ?>%"></div></div>
    </div>
    <div class="kpi <?= $lateCount > 0 ? 'danger' : '' ?>">
        <div class="label">Em atraso</div>
        <div class="value"><?= (int)$lateCount ?></div>
        <div class="text-xs text-muted">Resolver hoje protege a constância</div>
        <div class="streak-card mt-8" style="margin-top:10px;padding:8px 12px;font-size:12px">
            <div class="flame">🔥</div>
            <div><div class="num"><?= (int)($user['streak_days'] ?? 0) ?></div><div class="text-xs">dias seguidos</div></div>
        </div>
    </div>
</div>

<!-- Row: Today + Week recurring goals -->
<div class="grid grid-asym mb-24">
    <div class="card">
        <div class="flex-between mb-12">
            <h3 class="card-title">O que preciso fazer hoje <span class="muted"><?= e(pretty_weekday(today())) ?>, <?= e(fmt_date_br(today())) ?></span></h3>
            <a href="/index.php?r=today" class="btn btn-sm btn-ghost">Ver tudo</a>
        </div>
        <?php if (empty($todayTasks)): ?>
            <div class="empty">
                <div class="emoji">🗓️</div>
                <div class="title">Sem tarefas para hoje</div>
                <div>Use o calendário ou puxe uma tarefa de amanhã para hoje.</div>
            </div>
        <?php else: ?>
            <?php foreach ($todayTasks as $t): include __DIR__ . '/_task_row.php'; endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 class="card-title">Minha semana em execução <span class="muted">metas recorrentes</span></h3>
        <div class="card-subtle">Distribuição equilibrada entre conteúdo, networking, candidaturas e métricas.</div>
        <?php foreach ($recurring as $r): ?>
            <div style="margin-bottom:14px">
                <div class="flex-between" style="margin-bottom:4px">
                    <div class="text-sm" style="font-weight:600"><?= e($r['label']) ?></div>
                    <div class="text-xs text-muted"><?= (int)$r['done'] ?> / <?= (int)$r['target_per_week'] ?></div>
                </div>
                <div class="progress"><div class="fill" style="width: <?= (int)$r['pct'] ?>%; background:<?= e($r['color']) ?>"></div></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Row: Priority + Late + Milestones -->
<div class="grid grid-3 mb-24">
    <div class="card">
        <h3 class="card-title">Ações prioritárias <span class="muted">urgentes & altas</span></h3>
        <?php if (empty($priorityTasks)): ?>
            <div class="empty"><div class="emoji">🎯</div><div class="title">Sem prioridades pendentes</div></div>
        <?php else: ?>
            <?php foreach ($priorityTasks as $t): include __DIR__ . '/_task_row.php'; endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 class="card-title">Em atraso <span class="muted"><?= (int)$lateCount ?></span></h3>
        <?php if (empty($lateTasks)): ?>
            <div class="empty"><div class="emoji">✨</div><div class="title">Sem atrasos</div><div>Plano em dia. Mantenha a consistência.</div></div>
        <?php else: ?>
            <?php foreach ($lateTasks as $t): include __DIR__ . '/_task_row.php'; endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 class="card-title">Próximos marcos <span class="muted">objetivos</span></h3>
        <?php if (empty($milestones)): ?>
            <div class="empty"><div class="emoji">📍</div><div class="title">Sem marcos no horizonte</div></div>
        <?php else: ?>
            <?php foreach ($milestones as $m): ?>
                <div style="padding:10px 12px;border-radius:12px;background:var(--bg-soft);margin-bottom:8px;border:1px solid var(--border)">
                    <div style="font-weight:600;font-size:13.5px"><?= e($m['title']) ?></div>
                    <div class="text-xs text-muted">Prazo: <?= e(fmt_date_br($m['due_date'])) ?> · <?= e(priority_label($m['priority'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Row: Counters + Wins + Achievements -->
<div class="grid grid-3 mb-24">
    <div class="card">
        <h3 class="card-title">Resumo da Rota Plena</h3>
        <div class="grid grid-2" style="gap:10px">
            <div class="kpi"><div class="label">Tarefas</div><div class="value"><?= (int)$doneTasks ?>/<?= (int)$totalTasks ?></div><div class="text-xs text-muted">concluídas</div></div>
            <div class="kpi"><div class="label">Posts</div><div class="value"><?= (int)$publishedPosts ?></div><div class="text-xs text-muted">publicados</div></div>
            <div class="kpi"><div class="label">Contatos</div><div class="value"><?= (int)$contactsCount ?></div><div class="text-xs text-muted">no CRM</div></div>
            <div class="kpi"><div class="label">Vagas</div><div class="value"><?= (int)$applicationsCount ?></div><div class="text-xs text-muted">registradas</div></div>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Vitórias recentes</h3>
        <?php if (empty($recentWins)): ?>
            <div class="empty"><div class="emoji">🏁</div><div class="title">Conclua sua primeira tarefa</div></div>
        <?php else: ?>
            <?php foreach ($recentWins as $w): ?>
                <div style="display:flex;gap:10px;align-items:flex-start;padding:8px 0;border-bottom:1px solid var(--border)">
                    <div style="font-size:18px">✅</div>
                    <div>
                        <div class="text-sm" style="font-weight:600"><?= e($w['message']) ?></div>
                        <div class="text-xs text-muted"><?= e(fmt_date_br($w['created_at'])) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 class="card-title">Conquistas <span class="muted">Rota Plena</span></h3>
        <?php foreach ($achievements as $a): ?>
            <div class="achievement<?= empty($a['unlocked_at']) ? ' locked' : '' ?>">
                <div class="ico">🏆</div>
                <div>
                    <div style="font-weight:600;font-size:13px"><?= e($a['title']) ?></div>
                    <div class="text-xs text-muted"><?= e($a['description']) ?><?= $a['unlocked_at'] ? ' · desbloqueada' : '' ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
