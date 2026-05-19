<?php
$navMain = [
    ['dashboard',     'Painel',         'icon-grid'],
    ['today',         'Hoje',           'icon-sun'],
    ['agenda',        'Agenda',         'icon-cal'],
    ['roadmap',       'Plano 30/60/90', 'icon-route'],
    ['objectives',    'Objetivos',      'icon-target'],
    ['tasks',         'Tarefas',        'icon-check'],
];
$navPainel = [
    ['linkedin',      'LinkedIn',       'icon-linkedin'],
    ['resume',        'Currículo',      'icon-doc'],
    ['content',       'Conteúdo',       'icon-pen'],
    ['networking',    'Networking',     'icon-people'],
    ['jobs',          'Vagas',          'icon-briefcase'],
    ['interviews',    'Entrevistas',    'icon-mic'],
    ['metrics',       'Métricas',       'icon-chart'],
];
$navSys = [
    ['notifications', 'Notificações',   'icon-bell'],
    ['settings',      'Configurações',  'icon-gear'],
];

if (!function_exists('nav_icon')) {
function nav_icon(string $name): string {
    // minimal inline SVGs (stroke 1.6)
    $svgs = [
        'icon-grid'    => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
        'icon-sun'     => '<circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="4.2" y1="4.2" x2="6.4" y2="6.4"/><line x1="17.6" y1="17.6" x2="19.8" y2="19.8"/><line x1="2" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="22" y2="12"/><line x1="4.2" y1="19.8" x2="6.4" y2="17.6"/><line x1="17.6" y1="6.4" x2="19.8" y2="4.2"/>',
        'icon-cal'     => '<rect x="3" y="4" width="18" height="17" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/>',
        'icon-route'   => '<circle cx="6" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M6 8.5v4a4 4 0 0 0 4 4h4a4 4 0 0 1 4 4"/>',
        'icon-target'  => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4"/>',
        'icon-check'   => '<path d="M4 12.5l5 5L20 6"/>',
        'icon-linkedin'=> '<rect x="3" y="3" width="18" height="18" rx="3"/><rect x="6.6" y="10" width="2.6" height="7.5"/><circle cx="7.9" cy="7.4" r="1.4"/><path d="M12.4 17.5v-7.5h2.5v1.1c.5-.8 1.5-1.3 2.8-1.3 2 0 3 1.3 3 3.5v4.2h-2.6v-3.8c0-1-.4-1.5-1.3-1.5s-1.4.5-1.4 1.5v3.8z"/>',
        'icon-doc'     => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><polyline points="14 3 14 8 19 8"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="15" y2="16"/>',
        'icon-pen'     => '<path d="M4 20l4-1 11.5-11.5a2.5 2.5 0 0 0-3.5-3.5L4 16.5z"/><line x1="14" y1="5" x2="18.5" y2="9.5"/>',
        'icon-people'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 19c0-3 3-5 6.5-5s6.5 2 6.5 5"/><circle cx="17.5" cy="7" r="2.5"/><path d="M21.5 16.5c0-2-1.6-3.6-4-4"/>',
        'icon-briefcase'=> '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/>',
        'icon-mic'     => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0"/><line x1="12" y1="18" x2="12" y2="22"/>',
        'icon-chart'   => '<line x1="4" y1="20" x2="20" y2="20"/><rect x="6" y="11" width="3" height="7"/><rect x="11" y="7" width="3" height="11"/><rect x="16" y="14" width="3" height="4"/>',
        'icon-bell'    => '<path d="M6 16V11a6 6 0 0 1 12 0v5l1.5 2H4.5z"/><path d="M10 20a2 2 0 0 0 4 0"/>',
        'icon-gear'    => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.7l.1.1a2 2 0 0 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-1.7-.3 1.6 1.6 0 0 0-1 1.5V21a2 2 0 0 1-4 0v-.1A1.6 1.6 0 0 0 9 19.4a1.6 1.6 0 0 0-1.7.3l-.1.1a2 2 0 0 1-2.8-2.8l.1-.1a1.6 1.6 0 0 0 .3-1.7 1.6 1.6 0 0 0-1.5-1H3a2 2 0 0 1 0-4h.1A1.6 1.6 0 0 0 4.6 9a1.6 1.6 0 0 0-.3-1.7l-.1-.1a2 2 0 0 1 2.8-2.8l.1.1a1.6 1.6 0 0 0 1.7.3H9A1.6 1.6 0 0 0 10 3.1V3a2 2 0 0 1 4 0v.1a1.6 1.6 0 0 0 1 1.5 1.6 1.6 0 0 0 1.7-.3l.1-.1a2 2 0 0 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0-.3 1.7V9c.6.3 1 .8 1.4 1.4l.1.1A2 2 0 0 1 21 12a2 2 0 0 1-1.5 1.9l-.1.1z"/>',
    ];
    $body = $svgs[$name] ?? '';
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $body . '</svg>';
}
}
?>
<aside class="sidebar">
    <a href="/index.php" class="brand" style="text-decoration:none">
        <div class="logo-mark">RP</div>
        <div class="brand-text">
            <div class="name">Rota Plena</div>
            <div class="sub">Painel de execução</div>
        </div>
    </a>

    <nav class="nav-group">
        <div class="nav-group-title">Execução</div>
        <?php foreach ($navMain as [$r, $label, $ic]): ?>
            <a class="nav-item<?= active_route($r) ?>" href="/index.php?r=<?= e($r) ?>">
                <?= nav_icon($ic) ?>
                <span><?= e($label) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <nav class="nav-group">
        <div class="nav-group-title">Painéis</div>
        <?php foreach ($navPainel as [$r, $label, $ic]): ?>
            <a class="nav-item<?= active_route($r) ?>" href="/index.php?r=<?= e($r) ?>">
                <?= nav_icon($ic) ?>
                <span><?= e($label) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <nav class="nav-group">
        <div class="nav-group-title">Sistema</div>
        <?php foreach ($navSys as [$r, $label, $ic]): ?>
            <a class="nav-item<?= active_route($r) ?>" href="/index.php?r=<?= e($r) ?>">
                <?= nav_icon($ic) ?>
                <span><?= e($label) ?></span>
            </a>
        <?php endforeach; ?>
        <a class="nav-item" href="/logout.php">
            <?= nav_icon('icon-route') ?>
            <span>Sair</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        v1.0 · Plano carregado<br>
        <span style="opacity:.7">PDF estratégico</span>
    </div>
</aside>
