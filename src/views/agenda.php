<?php
$monthsPt = [1=>'janeiro',2=>'fevereiro',3=>'março',4=>'abril',5=>'maio',6=>'junho',7=>'julho',8=>'agosto',9=>'setembro',10=>'outubro',11=>'novembro',12=>'dezembro'];
$monthLabel = $monthsPt[(int)$startOfMonth->format('n')] . ' de ' . $startOfMonth->format('Y');
$weekdays = ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'];
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Agenda</h1>
        <div class="page-subtitle">Visualize, adiante e reagende sua execução.</div>
    </div>
    <a class="btn" href="/index.php?r=today">Hoje</a>
</div>

<div class="card mb-24">
    <div class="cal-toolbar">
        <div class="flex gap-12">
            <a class="btn btn-ghost btn-sm" href="/index.php?r=agenda&m=<?= e($prev) ?>">&larr; <?= e($monthsPt[(int)$startOfMonth->modify('-1 month')->format('n')]) ?></a>
            <h3><?= e($monthLabel) ?></h3>
            <a class="btn btn-ghost btn-sm" href="/index.php?r=agenda&m=<?= e($next) ?>"><?= e($monthsPt[(int)$startOfMonth->modify('+1 month')->format('n')]) ?> &rarr;</a>
        </div>
        <a class="btn btn-sm" href="/index.php?r=agenda&m=<?= e((new DateTimeImmutable('first day of this month'))->format('Y-m')) ?>">Mês atual</a>
    </div>

    <div class="cal-weekday-header">
        <?php foreach ($weekdays as $w): ?><div><?= e($w) ?></div><?php endforeach; ?>
    </div>
    <div class="cal-grid">
        <?php
        $cur = $startGrid;
        while ($cur <= $endGrid):
            $dayKey = $cur->format('Y-m-d');
            $isToday = $dayKey === today();
            $isOther = $cur->format('Y-m') !== $startOfMonth->format('Y-m');
            $dayTasks = $byDay[$dayKey] ?? [];
            $cnt = count($dayTasks);
            $overload = $cnt > 5;
        ?>
            <div class="cal-day<?= $isToday ? ' today' : '' ?><?= $isOther ? ' other-month' : '' ?>" title="<?= (int)$cnt ?> tarefas">
                <span class="day-num"><?= e($cur->format('j')) ?></span>
                <?php if ($cnt): ?>
                    <span class="count-pill<?= $overload ? ' over' : '' ?>"><?= (int)$cnt ?></span>
                    <?php foreach (array_slice($dayTasks, 0, 2) as $t): ?>
                        <span class="text-xs" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--text-soft)">
                            <span class="dot" style="background: <?= e($t['cat_color'] ?? '#4f46e5') ?>"></span><?= e(mb_strimwidth($t['title'], 0, 20, '…')) ?>
                        </span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php
            $cur = $cur->modify('+1 day');
        endwhile;
        ?>
    </div>
</div>

<div class="card">
    <h3 class="card-title">Esta semana <span class="muted"><?= count($weekTasks) ?> tarefas</span></h3>
    <?php if (empty($weekTasks)): ?>
        <div class="empty"><div class="emoji">📅</div><div class="title">Semana em aberto</div></div>
    <?php else: ?>
        <?php
        $byDate = [];
        foreach ($weekTasks as $t) $byDate[$t['due_date']][] = $t;
        ksort($byDate);
        foreach ($byDate as $date => $rows): ?>
            <div style="margin-top:14px">
                <div class="text-soft text-sm" style="font-weight:700"><?= e(pretty_weekday($date)) ?> · <?= e(fmt_date_br($date)) ?></div>
                <?php foreach ($rows as $t): include __DIR__ . '/_task_row.php'; endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
