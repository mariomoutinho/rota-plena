<?php
$now = new DateTimeImmutable('now');
if (!function_exists('strftime_pt')) {
function strftime_pt(DateTimeImmutable $d): string {
    $w = ['Sunday'=>'Domingo','Monday'=>'Segunda-feira','Tuesday'=>'Terça-feira','Wednesday'=>'Quarta-feira','Thursday'=>'Quinta-feira','Friday'=>'Sexta-feira','Saturday'=>'Sábado'];
    $m = [1=>'janeiro',2=>'fevereiro',3=>'março',4=>'abril',5=>'maio',6=>'junho',7=>'julho',8=>'agosto',9=>'setembro',10=>'outubro',11=>'novembro',12=>'dezembro'];
    return $w[$d->format('l')] . ', ' . $d->format('j') . ' de ' . $m[(int)$d->format('n')];
}
}
$dateLine = ucfirst(strftime_pt($now));
?>
<header class="topbar">
    <div style="display:flex;align-items:center;gap:10px;">
        <button class="icon-btn mobile-menu-btn" aria-label="Menu">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>
            </svg>
        </button>
        <div class="left">
            <div class="greeting"><?= e(greeting()) ?>, <?= e(explode(' ', $user['name'])[0]) ?></div>
            <div class="date-line" data-now-date><?= e($dateLine) ?></div>
        </div>
    </div>
    <div class="right">
        <div class="progress-pill" title="Progresso de hoje">
            <span>Hoje</span>
            <div class="bar"><div class="fill" style="width: <?= (int)$day_pct ?>%"></div></div>
            <span data-progress-text><?= (int)$today_done ?>/<?= (int)$today_total ?></span>
        </div>
        <a href="/index.php?r=today" class="btn btn-sm">Ver dia</a>
        <button class="icon-btn" data-toggle-theme aria-label="Alternar tema">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>
            </svg>
        </button>
    </div>
</header>
