<div class="page-header">
    <div>
        <h1 class="page-title">Painel de Conteúdo</h1>
        <div class="page-subtitle">Calendário editorial de 12 semanas · 24 ideias prontas · pilares balanceados.</div>
    </div>
    <button class="btn" data-open-modal="modal-new-post">+ Nova ideia</button>
</div>

<div class="grid grid-4 mb-24">
    <div class="kpi"><div class="label">Posts no plano</div><div class="value"><?= (int)$stats['total'] ?></div></div>
    <div class="kpi brand"><div class="label">Publicados</div><div class="value"><?= (int)$stats['published'] ?></div></div>
    <div class="kpi"><div class="label">Em rascunho</div><div class="value"><?= count($byStatus['draft']) ?></div></div>
    <div class="kpi"><div class="label">Agendados</div><div class="value"><?= count($byStatus['scheduled']) ?></div></div>
</div>

<div class="grid grid-2 mb-24">
    <div class="card">
        <h3 class="card-title">Ganchos / aberturas prontas</h3>
        <?php foreach ($hooks as $h):
            $hid = 'hook-' . $h['id'];
        ?>
            <div class="snippet">
                <div class="snippet-title">
                    <span><?= e($h['title']) ?></span>
                    <button class="btn btn-sm btn-ghost" data-copy="#<?= $hid ?>">Copiar</button>
                </div>
                <pre id="<?= $hid ?>"><?= e($h['body']) ?></pre>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="card">
        <h3 class="card-title">Comentários estratégicos</h3>
        <div class="card-subtle">12/semana é a meta. Use estes modelos como base.</div>
        <?php foreach ($comments as $c):
            $cid = 'com-' . $c['id'];
        ?>
            <div class="snippet">
                <div class="snippet-title">
                    <span><?= e($c['title']) ?></span>
                    <button class="btn btn-sm btn-ghost" data-copy="#<?= $cid ?>">Copiar</button>
                </div>
                <pre id="<?= $cid ?>"><?= e($c['body']) ?></pre>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card">
    <h3 class="card-title">Calendário editorial · 24 posts em 12 semanas</h3>
    <table class="table">
        <thead><tr><th>Semana</th><th>Título</th><th>Pilar</th><th>Formato</th><th>Status</th><th>Ações</th></tr></thead>
        <tbody>
        <?php foreach ($posts as $p): ?>
            <tr>
                <td>S<?= (int)$p['suggested_week'] ?></td>
                <td><strong><?= e($p['title']) ?></strong>
                    <?php if ($p['hook']): ?><div class="text-xs text-muted"><?= e(mb_strimwidth($p['hook'], 0, 90, '…')) ?></div><?php endif; ?>
                </td>
                <td><span class="badge"><?= e($p['pillar']) ?></span></td>
                <td><?= e($p['format']) ?></td>
                <td><span class="badge badge-cat"><?= e($p['status']) ?></span></td>
                <td class="flex gap-8">
                    <button class="btn btn-sm btn-ghost" data-open-modal="modal-post-<?= (int)$p['id'] ?>">Abrir</button>
                    <?php if ($p['status'] !== 'published'): ?>
                        <button class="btn btn-sm" onclick="RP.action({action:'mark_post_published',post_id:<?= (int)$p['id'] ?>}).then(r=>{if(r.ok) location.reload();});">Publicar</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal: new post -->
<div class="modal-backdrop" id="modal-new-post">
    <div class="modal">
        <h3>Nova ideia de post</h3>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_post">
            <div class="form-row"><label>Título</label><input type="text" name="title" required></div>
            <div class="form-row-h">
                <div class="form-row"><label>Pilar</label>
                    <select name="pillar">
                        <option value="storytelling">Storytelling</option>
                        <option value="técnico">Técnico</option>
                        <option value="gestão pública→TI">Gestão pública → TI</option>
                        <option value="autoridade">Autoridade</option>
                    </select>
                </div>
                <div class="form-row"><label>Formato</label>
                    <select name="format"><option>post</option><option>carrossel</option><option>artigo</option></select>
                </div>
                <div class="form-row"><label>Semana</label><input type="number" min="1" max="52" name="suggested_week"></div>
            </div>
            <div class="form-row"><label>Gancho</label><input type="text" name="hook" placeholder="A primeira linha que prende a atenção"></div>
            <div class="form-row"><label>Texto / rascunho</label><textarea name="body"></textarea></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
                <button class="btn">Salvar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modals: per-post edit -->
<?php foreach ($posts as $p): ?>
<div class="modal-backdrop" id="modal-post-<?= (int)$p['id'] ?>">
    <div class="modal">
        <h3><?= e($p['title']) ?></h3>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_post">
            <input type="hidden" name="post_id" value="<?= (int)$p['id'] ?>">
            <div class="form-row"><label>Título</label><input type="text" name="title" value="<?= e($p['title']) ?>"></div>
            <div class="form-row"><label>Gancho</label><input type="text" name="hook" value="<?= e($p['hook']) ?>"></div>
            <div class="form-row"><label>Texto</label><textarea name="body" style="min-height:160px"><?= e($p['body']) ?></textarea></div>
            <div class="form-row-h">
                <div class="form-row"><label>Pilar</label>
                    <select name="pillar">
                        <?php foreach (['storytelling','técnico','gestão pública→TI','autoridade'] as $opt): ?>
                            <option value="<?= e($opt) ?>" <?= $p['pillar']===$opt?'selected':'' ?>><?= e($opt) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Formato</label>
                    <select name="format">
                        <?php foreach (['post','carrossel','artigo'] as $opt): ?>
                            <option value="<?= e($opt) ?>" <?= $p['format']===$opt?'selected':'' ?>><?= e($opt) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row"><label>Semana</label><input type="number" name="suggested_week" value="<?= e($p['suggested_week']) ?>"></div>
                <div class="form-row"><label>Status</label>
                    <select name="status">
                        <?php foreach (['idea','draft','scheduled','published'] as $opt): ?>
                            <option value="<?= e($opt) ?>" <?= $p['status']===$opt?'selected':'' ?>><?= e($opt) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Agendar p/</label><input type="date" name="scheduled_for" value="<?= e($p['scheduled_for']) ?>"></div>
                <div class="form-row"><label>Publicado em</label><input type="date" name="published_at" value="<?= e($p['published_at']) ?>"></div>
                <div class="form-row"><label>URL</label><input type="url" name="post_url" value="<?= e($p['post_url']) ?>"></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Impressões</label><input type="number" name="impressions" value="<?= e($p['impressions']) ?>"></div>
                <div class="form-row"><label>Curtidas</label><input type="number" name="likes" value="<?= e($p['likes']) ?>"></div>
                <div class="form-row"><label>Comentários</label><input type="number" name="comments_count" value="<?= e($p['comments_count']) ?>"></div>
            </div>
            <div class="form-row"><label>Resultado/notas</label><input type="text" name="result_note" value="<?= e($p['result_note']) ?>"></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-close-modal>Fechar</button>
                <button class="btn">Salvar</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>
