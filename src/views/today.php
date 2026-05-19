<div class="page-header">
    <div>
        <h1 class="page-title">Hoje · <?= e(pretty_weekday(today())) ?>, <?= e(fmt_date_br(today())) ?></h1>
        <div class="page-subtitle"><?= e(motivational()) ?></div>
    </div>
    <a href="/index.php?r=agenda" class="btn btn-ghost">Ver agenda</a>
</div>

<div class="grid grid-asym">
    <div class="card">
        <h3 class="card-title">Tarefas de hoje <span class="muted"><?= count($todayTasks) ?></span></h3>
        <?php if (empty($todayTasks)): ?>
            <div class="empty"><div class="emoji">☀️</div><div class="title">Dia em aberto</div><div>Use a agenda para puxar tarefas de outros dias.</div></div>
        <?php else: ?>
            <?php foreach ($todayTasks as $t): include __DIR__ . '/_task_row.php'; endforeach; ?>
        <?php endif; ?>
    </div>

    <div>
        <div class="card mb-16">
            <h3 class="card-title">Amanhã</h3>
            <?php if (empty($tomorrowTasks)): ?>
                <div class="text-muted text-sm">Nenhuma tarefa.</div>
            <?php else: foreach ($tomorrowTasks as $t): include __DIR__ . '/_task_row.php'; endforeach; endif; ?>
        </div>
        <div class="card">
            <h3 class="card-title">Atrasadas</h3>
            <?php if (empty($lateTasks)): ?>
                <div class="text-muted text-sm">Plano em dia 👏</div>
            <?php else: foreach ($lateTasks as $t): include __DIR__ . '/_task_row.php'; endforeach; endif; ?>
        </div>
    </div>
</div>
