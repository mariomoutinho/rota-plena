<div class="page-header">
    <div>
        <h1 class="page-title">Plano 30 / 60 / 90 dias</h1>
        <div class="page-subtitle">Três ciclos. Cada um com objetivo, ritmo e provas de progresso.</div>
    </div>
</div>

<div class="grid grid-3 mb-24">
    <?php foreach ($phases as $p):
        $isCurrent = today() >= ($p['start_date'] ?? '0000-00-00') && today() <= ($p['end_date'] ?? '9999-12-31');
    ?>
        <div class="card" style="<?= $isCurrent ? 'border-color:var(--brand-500);box-shadow:0 0 0 3px rgba(79,70,229,.10);' : '' ?>">
            <div class="flex-between mb-12">
                <h3 class="card-title" style="margin:0"><?= e($p['title']) ?></h3>
                <?php if ($isCurrent): ?><span class="badge badge-cat">ciclo atual</span><?php endif; ?>
            </div>
            <div class="text-sm text-soft"><?= e($p['subtitle']) ?></div>
            <div class="text-xs text-muted mt-8"><?= e(fmt_date_br($p['start_date'])) ?> → <?= e(fmt_date_br($p['end_date'])) ?></div>

            <div class="flex gap-12 mt-16">
                <div class="ring" data-ring="phase-<?= (int)$p['id'] ?>" style="--p: <?= (int)$p['pct'] ?>;width:90px;height:90px">
                    <div class="ring-text"><strong><?= (int)$p['pct'] ?>%</strong><small>concluído</small></div>
                </div>
                <div style="flex:1">
                    <div class="text-sm" style="font-weight:600"><?= (int)$p['done'] ?>/<?= (int)$p['total'] ?> tarefas</div>
                    <div class="text-xs text-muted">em atraso: <?= (int)$p['late'] ?></div>
                    <div class="progress mt-8"><div class="fill" style="width: <?= (int)$p['pct'] ?>%"></div></div>
                </div>
            </div>

            <?php if ($p['description']): ?>
                <p class="text-xs text-muted mt-16" style="margin-bottom:0"><?= e($p['description']) ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php foreach ($phases as $p): ?>
    <div class="card mb-24">
        <div class="flex-between mb-12">
            <h3 class="card-title" style="margin:0"><?= e($p['title']) ?> <span class="muted"><?= (int)$p['done'] ?>/<?= (int)$p['total'] ?></span></h3>
            <div class="text-xs text-muted"><?= e(fmt_date_br($p['start_date'])) ?> → <?= e(fmt_date_br($p['end_date'])) ?></div>
        </div>
        <?php if (empty($p['tasks'])): ?>
            <div class="empty"><div class="emoji">📋</div><div class="title">Sem tarefas neste ciclo</div></div>
        <?php else: foreach ($p['tasks'] as $t): include __DIR__ . '/_task_row.php'; endforeach; endif; ?>
    </div>
<?php endforeach; ?>
