<div class="page-header">
    <div>
        <h1 class="page-title">Objetivos estratégicos</h1>
        <div class="page-subtitle">Os grandes movimentos da Rota Plena — extraídos do plano.</div>
    </div>
</div>

<div class="grid grid-2">
    <?php foreach ($objectives as $o): ?>
        <div class="card">
            <div class="flex-between mb-12">
                <h3 class="card-title" style="margin:0"><?= e($o['title']) ?></h3>
                <span class="badge badge-priority-<?= e($o['priority']) ?>"><?= e(priority_label($o['priority'])) ?></span>
            </div>
            <?php if ($o['description']): ?>
                <p class="text-sm text-soft" style="margin-top:0"><?= nl2br(e($o['description'])) ?></p>
            <?php endif; ?>
            <?php if ($o['why_matters']): ?>
                <div class="text-xs text-muted" style="background:var(--bg-soft);padding:8px 12px;border-radius:10px;margin-bottom:10px">
                    <strong>Por que importa:</strong> <?= e($o['why_matters']) ?>
                </div>
            <?php endif; ?>

            <div class="flex-between" style="margin-top:8px">
                <div class="text-xs text-muted">Progresso · <?= (int)$o['done'] ?>/<?= (int)$o['total'] ?> tarefas</div>
                <div class="text-xs text-muted">Prazo: <?= e(fmt_date_br($o['due_date'])) ?></div>
            </div>
            <div class="progress mt-8"><div class="fill" style="width: <?= (int)$o['pct'] ?>%"></div></div>

            <?php if ($o['success_indicators']): ?>
                <div class="text-xs text-muted mt-16"><strong>Indicadores:</strong> <?= e($o['success_indicators']) ?></div>
            <?php endif; ?>

            <?php if (!empty($o['tasks'])): ?>
                <div class="divider"></div>
                <div class="text-xs text-muted mb-12">Tarefas relacionadas</div>
                <?php foreach ($o['tasks'] as $t): include __DIR__ . '/_task_row.php'; endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
