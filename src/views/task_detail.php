<div class="page-header">
    <div>
        <h1 class="page-title"><?= e($task['title']) ?></h1>
        <div class="page-subtitle">
            <span class="badge badge-priority-<?= e($task['priority']) ?>"><?= e(priority_label($task['priority'])) ?></span>
            <span class="badge badge-status-<?= e($task['status']) ?>"><?= e(status_label($task['status'])) ?></span>
            <?php if ($task['cat_name']): ?><span class="badge badge-cat"><?= e($task['cat_name']) ?></span><?php endif; ?>
            <?php if ($task['phase_title']): ?><span class="badge"><?= e($task['phase_title']) ?></span><?php endif; ?>
        </div>
    </div>
    <a href="/index.php?r=tasks" class="btn btn-ghost">← Voltar</a>
</div>

<div class="grid grid-asym">
    <div class="card">
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_task">
            <input type="hidden" name="task_id" value="<?= (int)$task['id'] ?>">
            <input type="hidden" name="redirect" value="/index.php?r=task&id=<?= (int)$task['id'] ?>">

            <div class="form-row"><label>Título</label><input type="text" name="title" value="<?= e($task['title']) ?>" required></div>
            <div class="form-row"><label>Descrição</label><textarea name="description"><?= e($task['description']) ?></textarea></div>

            <div class="form-row"><label>Por que esta tarefa importa</label>
                <div class="text-sm text-soft" style="background:var(--bg-soft);padding:10px 12px;border-radius:10px">
                    <?= $task['why_matters'] ? nl2br(e($task['why_matters'])) : '<span class="text-muted">— não definido —</span>' ?>
                </div>
            </div>

            <div class="form-row-h">
                <div class="form-row"><label>Status</label>
                    <select name="status">
                        <?php foreach (['pending','in_progress','done','skipped'] as $s): ?>
                            <option value="<?= e($s) ?>" <?= $task['status']===$s?'selected':'' ?>><?= e(status_label($s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Prioridade</label>
                    <select name="priority">
                        <?php foreach (['urgent','high','medium','low','waiting'] as $p): ?>
                            <option value="<?= e($p) ?>" <?= $task['priority']===$p?'selected':'' ?>><?= e(priority_label($p)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Prazo</label><input type="date" name="due_date" value="<?= e($task['due_date']) ?>"></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Categoria</label>
                    <select name="category_id"><option value="">—</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= $task['category_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Ciclo</label>
                    <select name="phase_id"><option value="">—</option>
                    <?php foreach ($phases as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= $task['phase_id']==$p['id']?'selected':'' ?>><?= e($p['title']) ?></option>
                    <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Objetivo</label>
                    <select name="objective_id"><option value="">—</option>
                    <?php foreach ($objectives as $o): ?>
                        <option value="<?= (int)$o['id'] ?>" <?= $task['objective_id']==$o['id']?'selected':'' ?>><?= e($o['title']) ?></option>
                    <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row"><label>Notas</label><textarea name="notes" placeholder="Anote o que aprendeu, o que tem dúvida, próximos passos…"><?= e($task['notes']) ?></textarea></div>
            <div class="modal-actions">
                <button class="btn">Salvar alterações</button>
            </div>
        </form>
        <form method="post" action="/index.php" data-confirm="Remover esta tarefa?" style="margin-top:12px;text-align:right">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete_task">
            <input type="hidden" name="task_id" value="<?= (int)$task['id'] ?>">
            <input type="hidden" name="redirect" value="/index.php?r=tasks">
            <button class="btn btn-danger btn-sm">Remover tarefa</button>
        </form>
    </div>

    <div>
        <div class="card mb-16">
            <h3 class="card-title">Subtarefas</h3>
            <?php if (empty($subtasks)): ?>
                <div class="text-muted text-sm">Sem subtarefas.</div>
            <?php else: foreach ($subtasks as $s): ?>
                <label class="task-row" style="cursor:pointer">
                    <span class="task-check<?= $s['is_done']?' checked':'' ?>" data-subtask-id="<?= (int)$s['id'] ?>" onclick="event.preventDefault(); RP.action({action:'toggle_subtask',subtask_id:<?= (int)$s['id'] ?>}).then(()=>{this.classList.toggle('checked')});"></span>
                    <span class="task-title"><?= e($s['title']) ?></span>
                </label>
            <?php endforeach; endif; ?>
        </div>

        <div class="card">
            <h3 class="card-title">Ações rápidas</h3>
            <div class="flex gap-12" style="flex-direction:column">
                <?php if (today() !== ($task['due_date'] ?? '')): ?>
                    <button class="btn btn-ghost" data-advance-task="<?= (int)$task['id'] ?>">Adiantar para hoje</button>
                <?php endif; ?>
                <button class="btn btn-ghost" data-reschedule-task="<?= (int)$task['id'] ?>">Reagendar</button>
            </div>
        </div>
    </div>
</div>
