<?php
// Partial: renders a task row. Expects $t (assoc) and optionally $showActions (bool, default true).
$showActions = $showActions ?? true;
$late = is_late($t);
$done = ($t['status'] === 'done');
$cls = $done ? 'task-row done' : ($late ? 'task-row late' : 'task-row');
?>
<div class="<?= $cls ?>" data-task-id="<?= (int)$t['id'] ?>">
    <button type="button" class="task-check<?= $done ? ' checked' : '' ?>" aria-label="Concluir"></button>
    <div class="task-body">
        <div class="task-title"><?= e($t['title']) ?></div>
        <div class="task-meta">
            <span class="badge badge-priority-<?= e($t['priority']) ?>"><?= e(priority_label($t['priority'])) ?></span>
            <?php if (!empty($t['cat_name'])): ?>
                <span class="badge badge-cat"><?= e($t['cat_name']) ?></span>
            <?php endif; ?>
            <?php if (!empty($t['due_date'])): ?>
                <span title="Prazo"><?= e(fmt_date_br($t['due_date'])) ?></span>
            <?php endif; ?>
            <?php if ($late): ?>
                <span class="badge badge-status-late">Atrasada</span>
            <?php endif; ?>
            <?php if (!empty($t['advanced_from'])): ?>
                <span class="badge" style="background:#fef3c7;color:#92400e;">Adiantada</span>
            <?php endif; ?>
            <?php if (!empty($t['objective_title'])): ?>
                <span class="text-xs text-muted">· <?= e($t['objective_title']) ?></span>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($showActions): ?>
    <div class="task-actions">
        <?php if (!$done && $t['due_date'] !== today()): ?>
            <button title="Adiantar para hoje" data-advance-task="<?= (int)$t['id'] ?>">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg>
            </button>
        <?php endif; ?>
        <button title="Reagendar" data-reschedule-task="<?= (int)$t['id'] ?>">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/></svg>
        </button>
        <a href="/index.php?r=task&amp;id=<?= (int)$t['id'] ?>" title="Detalhes">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="16" y1="16" x2="21" y2="21"/></svg>
        </a>
    </div>
    <?php endif; ?>
</div>
