<div class="page-header">
    <div>
        <h1 class="page-title">Tarefas</h1>
        <div class="page-subtitle">Checklist completo da Rota Plena — filtre, ordene, complete, adiante.</div>
    </div>
    <button class="btn" data-open-modal="modal-new-task">+ Nova tarefa</button>
</div>

<form class="filters" method="get" action="/index.php">
    <input type="hidden" name="r" value="tasks">
    <input type="search" name="q" placeholder="Buscar tarefa…" value="<?= e($filters['q']) ?>">
    <select name="cat">
        <option value="">Todas as categorias</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= e($c['slug']) ?>" <?= $filters['cat']===$c['slug']?'selected':'' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="phase">
        <option value="">Todos os ciclos</option>
        <?php foreach ($phases as $p): ?>
            <option value="<?= e($p['slug']) ?>" <?= $filters['phase']===$p['slug']?'selected':'' ?>><?= e($p['title']) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="status">
        <option value="">Qualquer status</option>
        <option value="pending"     <?= $filters['status']==='pending'?'selected':'' ?>>Pendente</option>
        <option value="in_progress" <?= $filters['status']==='in_progress'?'selected':'' ?>>Em execução</option>
        <option value="done"        <?= $filters['status']==='done'?'selected':'' ?>>Concluída</option>
    </select>
    <select name="priority">
        <option value="">Qualquer prioridade</option>
        <?php foreach (['urgent','high','medium','low','waiting'] as $p): ?>
            <option value="<?= e($p) ?>" <?= $filters['priority']===$p?'selected':'' ?>><?= e(priority_label($p)) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-sm" type="submit">Filtrar</button>
    <a class="btn btn-sm btn-ghost" href="/index.php?r=tasks">Limpar</a>
</form>

<div class="card">
    <h3 class="card-title">Resultados <span class="muted"><?= count($tasks) ?> tarefas</span></h3>
    <?php if (empty($tasks)): ?>
        <div class="empty"><div class="emoji">🔍</div><div class="title">Nada encontrado</div></div>
    <?php else: foreach ($tasks as $t): include __DIR__ . '/_task_row.php'; endforeach; endif; ?>
</div>

<!-- Modal: Nova tarefa -->
<div class="modal-backdrop" id="modal-new-task">
    <div class="modal">
        <h3>Nova tarefa</h3>
        <div class="sub">Adicione uma ação ao plano. Você pode vinculá-la a um objetivo e ciclo.</div>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_task">
            <input type="hidden" name="redirect" value="/index.php?r=tasks">
            <div class="form-row"><label>Título</label><input name="title" type="text" required></div>
            <div class="form-row"><label>Descrição</label><textarea name="description"></textarea></div>
            <div class="form-row-h">
                <div class="form-row"><label>Categoria</label>
                    <select name="category_id"><option value="">—</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Ciclo</label>
                    <select name="phase_id"><option value="">—</option>
                        <?php foreach ($phases as $p): ?>
                            <option value="<?= (int)$p['id'] ?>"><?= e($p['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Objetivo</label>
                    <select name="objective_id"><option value="">—</option>
                        <?php foreach ($objectives as $o): ?>
                            <option value="<?= (int)$o['id'] ?>"><?= e($o['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Prioridade</label>
                    <select name="priority">
                        <?php foreach (['urgent','high','medium','low','waiting'] as $p): ?>
                            <option value="<?= e($p) ?>" <?= $p==='medium'?'selected':'' ?>><?= e(priority_label($p)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Data</label><input type="date" name="due_date"></div>
                <div class="form-row"><label>Meta do dia?</label>
                    <select name="is_daily_goal"><option value="0">Não</option><option value="1">Sim</option></select>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
                <button type="submit" class="btn">Criar tarefa</button>
            </div>
        </form>
    </div>
</div>
