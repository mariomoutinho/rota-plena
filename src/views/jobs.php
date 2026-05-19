<?php
$statusLabels = [
    'mapped'=>'Mapeada','tailoring_resume'=>'Currículo adaptado','applied'=>'Candidatura enviada',
    'recruiter_contacted'=>'Recrutador contatado','screening'=>'Em triagem','interview'=>'Entrevista',
    'rejected'=>'Rejeitada','advanced'=>'Avançou',
];
$trackLabels = ['pmo_it'=>'Projetos de TI / PMO','governance_digital'=>'Governança / TD'];
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Vagas e candidaturas</h1>
        <div class="page-subtitle">Pipeline de candidaturas com próxima ação por vaga.</div>
    </div>
    <button class="btn" data-open-modal="modal-new-job">+ Registrar vaga</button>
</div>

<div class="grid mb-24" style="grid-template-columns:repeat(8,1fr);gap:10px">
    <?php foreach ($stats as $k=>$v): ?>
        <div class="kpi">
            <div class="label" style="text-transform:none;letter-spacing:.4px;font-size:11px"><?= e($statusLabels[$k]) ?></div>
            <div class="value" style="font-size:22px"><?= (int)$v ?></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <h3 class="card-title">Pipeline <span class="muted"><?= count($jobs) ?></span></h3>
    <?php if (empty($jobs)): ?>
        <div class="empty"><div class="emoji">🎯</div><div class="title">Sem candidaturas registradas</div><div>Adicione a primeira vaga mapeada.</div></div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>Cargo / Empresa</th><th>Trilha</th><th>Status</th><th>Candidatura</th><th>Próxima ação</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($jobs as $j): ?>
            <tr>
                <td><strong><?= e($j['role_title']) ?></strong>
                    <div class="text-xs text-muted"><?= e($j['company']) ?><?= $j['url'] ? ' · <a href="'.e($j['url']).'" target="_blank" rel="noopener">link</a>' : '' ?></div>
                </td>
                <td><span class="badge"><?= e($trackLabels[$j['track']] ?? $j['track']) ?></span></td>
                <td><span class="badge badge-cat"><?= e($statusLabels[$j['status']] ?? $j['status']) ?></span></td>
                <td><?= e(fmt_date_br($j['applied_at'])) ?><div class="text-xs text-muted"><?= e($j['source']) ?></div></td>
                <td><?= e($j['next_action']) ?><?= $j['next_action_at'] ? ' <span class="text-xs text-muted">('.e(fmt_date_br($j['next_action_at'])).')</span>' : '' ?></td>
                <td><button class="btn btn-sm btn-ghost" data-open-modal="modal-job-<?= (int)$j['id'] ?>">Editar</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<!-- Modals -->
<div class="modal-backdrop" id="modal-new-job">
    <div class="modal">
        <h3>Nova vaga</h3>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_job">
            <div class="form-row-h">
                <div class="form-row"><label>Cargo</label><input type="text" name="role_title" required></div>
                <div class="form-row"><label>Empresa</label><input type="text" name="company" required></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Trilha</label>
                    <select name="track">
                        <?php foreach ($trackLabels as $k=>$v): ?>
                            <option value="<?= e($k) ?>"><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Status</label>
                    <select name="status">
                        <?php foreach ($statusLabels as $k=>$v): ?>
                            <option value="<?= e($k) ?>"><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Link</label><input type="url" name="url"></div>
                <div class="form-row"><label>Fonte</label><input type="text" name="source" placeholder="LinkedIn / Vagas / Catho..."></div>
                <div class="form-row"><label>Data da candidatura</label><input type="date" name="applied_at"></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Próxima ação</label><input type="text" name="next_action"></div>
                <div class="form-row"><label>Quando</label><input type="date" name="next_action_at"></div>
            </div>
            <div class="form-row"><label>Notas</label><textarea name="notes"></textarea></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
                <button class="btn">Registrar</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($jobs as $j): ?>
<div class="modal-backdrop" id="modal-job-<?= (int)$j['id'] ?>">
    <div class="modal">
        <h3><?= e($j['role_title']) ?> · <?= e($j['company']) ?></h3>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_job">
            <input type="hidden" name="id" value="<?= (int)$j['id'] ?>">
            <div class="form-row-h">
                <div class="form-row"><label>Cargo</label><input type="text" name="role_title" value="<?= e($j['role_title']) ?>"></div>
                <div class="form-row"><label>Empresa</label><input type="text" name="company" value="<?= e($j['company']) ?>"></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Trilha</label>
                    <select name="track">
                        <?php foreach ($trackLabels as $k=>$v): ?>
                            <option value="<?= e($k) ?>" <?= $j['track']===$k?'selected':'' ?>><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Status</label>
                    <select name="status">
                        <?php foreach ($statusLabels as $k=>$v): ?>
                            <option value="<?= e($k) ?>" <?= $j['status']===$k?'selected':'' ?>><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Link</label><input type="url" name="url" value="<?= e($j['url']) ?>"></div>
                <div class="form-row"><label>Fonte</label><input type="text" name="source" value="<?= e($j['source']) ?>"></div>
                <div class="form-row"><label>Candidatura em</label><input type="date" name="applied_at" value="<?= e($j['applied_at']) ?>"></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Próxima ação</label><input type="text" name="next_action" value="<?= e($j['next_action']) ?>"></div>
                <div class="form-row"><label>Quando</label><input type="date" name="next_action_at" value="<?= e($j['next_action_at']) ?>"></div>
            </div>
            <div class="form-row"><label>Notas</label><textarea name="notes"><?= e($j['notes']) ?></textarea></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-close-modal>Fechar</button>
                <button class="btn">Salvar</button>
            </div>
        </form>
        <form method="post" action="/index.php" data-confirm="Remover este registro?" style="margin-top:8px;text-align:left">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete_job">
            <input type="hidden" name="id" value="<?= (int)$j['id'] ?>">
            <button class="btn btn-danger btn-sm">Remover vaga</button>
        </form>
    </div>
</div>
<?php endforeach; ?>
