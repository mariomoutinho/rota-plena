<?php
/**
 * Master layout. Expects:
 *   $pageTitle (string)
 *   $contentView (string path)
 *   variables for the view
 */
$user = Auth::user();
$appCfg = $GLOBALS['config'];

// Day progress for the top pill.
$today_total = (int) Db::val(
    'SELECT COUNT(*) FROM tasks WHERE user_id = ? AND (due_date = ? OR (is_daily_goal=1 AND due_date IS NULL))',
    [Auth::id(), today()]
);
$today_done = (int) Db::val(
    "SELECT COUNT(*) FROM tasks
       WHERE user_id = ? AND status='done'
         AND substr(completed_at, 1, 10) = ?",
    [Auth::id(), today()]
);
$day_pct = $today_total > 0 ? (int) floor($today_done * 100 / $today_total) : 0;

// Flash messages
$flashes = flash_get();
?>
<!doctype html>
<html lang="pt-BR" data-theme="<?= e($user['theme'] ?? 'light') ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<title><?= e($pageTitle ?? 'Rota Plena') ?> · Rota Plena</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="app-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="main">
        <?php include __DIR__ . '/topbar.php'; ?>

        <main class="page">
            <?php foreach ($flashes as $f): ?>
                <div class="toast <?= e($f['type']) ?>" style="margin-bottom:14px;display:inline-block"><?= e($f['msg']) ?></div>
            <?php endforeach; ?>

            <?php include $contentView; ?>
        </main>
    </div>
</div>

<!-- Celebration template -->
<template id="tpl-celebrate">
    <div class="celebrate-backdrop">
        <div class="celebrate-card">
            <div class="balloon"></div>
            <h2>Meta do dia concluída!</h2>
            <p data-celebrate-msg>Você não está apenas planejando sua transição — está construindo ela.</p>
            <button class="btn" data-close-modal>Continuar</button>
        </div>
    </div>
</template>

<script src="/assets/js/app.js"></script>
</body>
</html>
