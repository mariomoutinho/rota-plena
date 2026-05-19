<?php
$catLabels = [
    'recruiter'=>'Recrutador','headhunter'=>'Hunter','it_manager'=>'Gestor de TI','pmo_manager'=>'PMO Manager',
    'agile_coach'=>'Agile Coach','digital_transformation'=>'Head TD','govtech'=>'Govtech','healthtech'=>'Healthtech','other'=>'Outros',
];
$statusLabels = [
    'to_follow'=>'A seguir','invite_sent'=>'Convite enviado','connected'=>'Conectado',
    'message_sent'=>'Mensagem enviada','replied'=>'Respondeu','opportunity'=>'Oportunidade',
];
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Networking</h1>
        <div class="page-subtitle">Mini CRM da rede + buscas e mensagens prontas.</div>
    </div>
    <button class="btn" data-open-modal="modal-new-contact">+ Adicionar contato</button>
</div>

<div class="grid grid-3 mb-24">
    <?php foreach ($netGoals as $g): ?>
        <div class="card">
            <div class="text-xs text-muted"><?= e($g['label']) ?></div>
            <div class="value" style="font-size:24px;font-weight:700"><?= (int)$g['done'] ?> / <?= (int)$g['target_per_week'] ?></div>
            <div class="progress mt-8"><div class="fill" style="width: <?= (int)$g['pct'] ?>%;background:<?= e($g['color']) ?>"></div></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card mb-24">
    <h3 class="card-title">Funil da rede</h3>
    <div class="grid grid-3" style="grid-template-columns:repeat(6,1fr)">
        <?php foreach ($stats as $k => $v): ?>
            <div class="kpi">
                <div class="label" style="text-transform:none;letter-spacing:.5px"><?= e($statusLabels[$k]) ?></div>
                <div class="value" style="font-size:22px"><?= (int)$v ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card mb-24">
    <h3 class="card-title">Contatos <span class="muted"><?= count($contacts) ?></span></h3>
    <?php if (empty($contacts)): ?>
        <div class="empty"><div class="emoji">🤝</div><div class="title">CRM em branco</div><div>Mapeie 30 perfis no painel "LinkedIn" e adicione aqui.</div></div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>Nome</th><th>Cargo / Empresa</th><th>Categoria</th><th>Status</th><th>Próxima ação</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($contacts as $c): ?>
            <tr>
                <td><strong><?= e($c['name']) ?></strong>
                    <?php if ($c['linkedin_url']): ?><div class="text-xs"><a href="<?= e($c['linkedin_url']) ?>" target="_blank" rel="noopener">abrir LinkedIn</a></div><?php endif; ?>
                </td>
                <td><?= e($c['role_title']) ?><div class="text-xs text-muted"><?= e($c['company']) ?></div></td>
                <td><span class="badge"><?= e($catLabels[$c['category']] ?? $c['category']) ?></span></td>
                <td><span class="badge badge-cat"><?= e($statusLabels[$c['status']] ?? $c['status']) ?></span></td>
                <td><?= e($c['next_action']) ?><?= $c['next_action_at'] ? ' <span class="text-xs text-muted">('.e(fmt_date_br($c['next_action_at'])).')</span>' : '' ?></td>
                <td><button class="btn btn-sm btn-ghost" data-open-modal="modal-contact-<?= (int)$c['id'] ?>">Editar</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="grid grid-2">
    <div class="card">
        <h3 class="card-title">Mensagens prontas</h3>
        <?php foreach ($messages as $m):
            $mid = 'msg-' . $m['id'];
        ?>
            <div class="snippet">
                <div class="snippet-title"><span><?= e($m['title']) ?></span>
                    <button class="btn btn-sm btn-ghost" data-copy="#<?= $mid ?>">Copiar</button>
                </div>
                <pre id="<?= $mid ?>"><?= e($m['body']) ?></pre>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <h3 class="card-title">Buscas booleanas</h3>
        <?php foreach ($searches as $s):
            $sid = 'srh-' . $s['id'];
        ?>
            <div class="snippet">
                <div class="snippet-title"><span><?= e($s['title']) ?></span>
                    <button class="btn btn-sm btn-ghost" data-copy="#<?= $sid ?>">Copiar</button>
                </div>
                <pre id="<?= $sid ?>"><?= e($s['body']) ?></pre>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modals -->
<div class="modal-backdrop" id="modal-new-contact">
    <div class="modal">
        <h3>Novo contato</h3>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_contact">
            <div class="form-row"><label>Nome</label><input type="text" name="name" required></div>
            <div class="form-row-h">
                <div class="form-row"><label>Cargo</label><input type="text" name="role_title"></div>
                <div class="form-row"><label>Empresa</label><input type="text" name="company"></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Categoria</label>
                    <select name="category">
                        <?php foreach ($catLabels as $k=>$v): ?>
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
            <div class="form-row"><label>LinkedIn URL</label><input type="url" name="linkedin_url"></div>
            <div class="form-row"><label>Notas</label><textarea name="notes"></textarea></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
                <button class="btn">Adicionar</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($contacts as $c): ?>
<div class="modal-backdrop" id="modal-contact-<?= (int)$c['id'] ?>">
    <div class="modal">
        <h3>Editar contato</h3>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_contact">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <div class="form-row"><label>Nome</label><input type="text" name="name" value="<?= e($c['name']) ?>"></div>
            <div class="form-row-h">
                <div class="form-row"><label>Cargo</label><input type="text" name="role_title" value="<?= e($c['role_title']) ?>"></div>
                <div class="form-row"><label>Empresa</label><input type="text" name="company" value="<?= e($c['company']) ?>"></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Categoria</label>
                    <select name="category">
                        <?php foreach ($catLabels as $k=>$v): ?>
                            <option value="<?= e($k) ?>" <?= $c['category']===$k?'selected':'' ?>><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Status</label>
                    <select name="status">
                        <?php foreach ($statusLabels as $k=>$v): ?>
                            <option value="<?= e($k) ?>" <?= $c['status']===$k?'selected':'' ?>><?= e($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row"><label>LinkedIn</label><input type="url" name="linkedin_url" value="<?= e($c['linkedin_url']) ?>"></div>
            <div class="form-row-h">
                <div class="form-row"><label>Próxima ação</label><input type="text" name="next_action" value="<?= e($c['next_action']) ?>"></div>
                <div class="form-row"><label>Quando</label><input type="date" name="next_action_at" value="<?= e($c['next_action_at']) ?>"></div>
                <div class="form-row"><label>Último contato</label><input type="date" name="last_contact" value="<?= e($c['last_contact']) ?>"></div>
            </div>
            <div class="form-row"><label>Notas</label><textarea name="notes"><?= e($c['notes']) ?></textarea></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-close-modal>Fechar</button>
                <button class="btn">Salvar</button>
            </div>
        </form>
        <form method="post" action="/index.php" data-confirm="Remover este contato?" style="margin-top:8px;text-align:left">
            <?= csrf_field() ?><input type="hidden" name="action" value="delete_contact"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button class="btn btn-danger btn-sm">Remover contato</button>
        </form>
    </div>
</div>
<?php endforeach; ?>
