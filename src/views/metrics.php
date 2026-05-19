<?php
$tiles = [
    'impressions_7d'      => ['Impressões (7d)', 'em publicações'],
    'profile_views_90d'   => ['Visualizações de perfil', 'últimos 90 dias'],
    'search_appearances'  => ['Aparições em busca', 'no LinkedIn'],
    'followers'           => ['Seguidores', ''],
    'posts_count'         => ['Posts publicados', 'no período'],
    'comments_count'      => ['Comentários feitos', 'no período'],
    'connections_sent'    => ['Conexões enviadas', 'no período'],
    'connections_accepted'=> ['Conexões aceitas', ''],
    'messages_sent'       => ['Mensagens enviadas', ''],
    'applications'        => ['Candidaturas', ''],
    'interviews'          => ['Entrevistas', ''],
];

function trend_badge(?array $d): string {
    if (!$d) return '<span class="badge">—</span>';
    if ($d['sign'] === '+') return '<span class="badge" style="background:#dcfce7;color:#166534;border-color:#86efac">+'.$d['diff'].' ('. $d['pct'] .'%)</span>';
    if ($d['sign'] === '-') return '<span class="badge" style="background:#fee2e2;color:#991b1b;border-color:#fca5a5">'.$d['diff'].' ('. $d['pct'] .'%)</span>';
    return '<span class="badge">sem mudança</span>';
}
?>
<div class="page-header">
    <div>
        <h1 class="page-title">Métricas de evolução</h1>
        <div class="page-subtitle">Lance manualmente os números do LinkedIn. Compare semana a semana.</div>
    </div>
    <button class="btn" data-open-modal="modal-snapshot">+ Lançar snapshot</button>
</div>

<?php if ($latest): ?>
<div class="grid grid-4 mb-24">
    <?php foreach ($tiles as $key => [$label, $sub]):
        $val = $latest[$key] ?? null;
        $d   = $deltas[$key] ?? null;
    ?>
        <div class="kpi">
            <div class="label"><?= e($label) ?></div>
            <div class="value"><?= $val !== null ? (int)$val : '—' ?></div>
            <div class="text-xs text-muted mt-8"><?= trend_badge($d) ?> <?= e($sub) ?></div>
        </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="empty mb-24"><div class="emoji">📊</div><div class="title">Nenhum snapshot ainda</div><div>Clique em "+ Lançar snapshot" para registrar os números atuais.</div></div>
<?php endif; ?>

<div class="card">
    <h3 class="card-title">Histórico</h3>
    <?php if (empty($snapshots)): ?>
        <div class="text-muted text-sm">Sem snapshots.</div>
    <?php else: ?>
    <table class="table">
        <thead>
            <tr><th>Data</th><th>Impressões 7d</th><th>Views 90d</th><th>Buscas</th><th>Seguidores</th><th>Posts</th><th>Comentários</th><th>Conexões enviadas</th><th>Aplicações</th><th>Entrevistas</th></tr>
        </thead>
        <tbody>
        <?php foreach ($snapshots as $s): ?>
            <tr>
                <td><?= e(fmt_date_br($s['snapshot_date'])) ?></td>
                <td><?= e($s['impressions_7d']) ?></td>
                <td><?= e($s['profile_views_90d']) ?></td>
                <td><?= e($s['search_appearances']) ?></td>
                <td><?= e($s['followers']) ?></td>
                <td><?= e($s['posts_count']) ?></td>
                <td><?= e($s['comments_count']) ?></td>
                <td><?= e($s['connections_sent']) ?></td>
                <td><?= e($s['applications']) ?></td>
                <td><?= e($s['interviews']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<!-- Modal: snapshot -->
<div class="modal-backdrop" id="modal-snapshot">
    <div class="modal">
        <h3>Lançar métricas</h3>
        <div class="sub">Use os números visíveis no painel do LinkedIn. Datas duplicadas atualizam o registro existente.</div>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_metric_snapshot">
            <div class="form-row"><label>Data</label><input type="date" name="snapshot_date" value="<?= e(today()) ?>"></div>
            <div class="form-row-h">
                <div class="form-row"><label>Impressões (7d)</label><input type="number" name="impressions_7d"></div>
                <div class="form-row"><label>Visualizações (90d)</label><input type="number" name="profile_views_90d"></div>
                <div class="form-row"><label>Aparições em busca</label><input type="number" name="search_appearances"></div>
                <div class="form-row"><label>Seguidores</label><input type="number" name="followers"></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Posts</label><input type="number" name="posts_count"></div>
                <div class="form-row"><label>Comentários</label><input type="number" name="comments_count"></div>
                <div class="form-row"><label>Conexões enviadas</label><input type="number" name="connections_sent"></div>
                <div class="form-row"><label>Conexões aceitas</label><input type="number" name="connections_accepted"></div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Mensagens</label><input type="number" name="messages_sent"></div>
                <div class="form-row"><label>Candidaturas</label><input type="number" name="applications"></div>
                <div class="form-row"><label>Entrevistas</label><input type="number" name="interviews"></div>
            </div>
            <div class="form-row"><label>Notas</label><input type="text" name="note"></div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
                <button class="btn">Salvar snapshot</button>
            </div>
        </form>
    </div>
</div>
