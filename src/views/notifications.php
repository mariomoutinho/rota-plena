<div class="page-header">
    <div>
        <h1 class="page-title">Notificações</h1>
        <div class="page-subtitle">Histórico de envios e teste do WhatsApp.</div>
    </div>
</div>

<div class="grid grid-3 mb-24">
    <div class="card">
        <h3 class="card-title">Modo atual</h3>
        <div class="text-sm text-soft">
            <strong><?= e(strtoupper($cfg['mode'])) ?></strong>
            <?= !empty($settings['simulated_mode']) ? ' · simulado no perfil' : '' ?>
        </div>
        <div class="text-xs text-muted mt-8">Recipient: <?= e($settings['phone_recipient'] ?? $cfg['recipient']) ?></div>
        <div class="text-xs text-muted">Template: <?= e($cfg['template_name']) ?> (<?= e($cfg['template_lang']) ?>)</div>
    </div>
    <div class="card">
        <h3 class="card-title">Disparar agora</h3>
        <p class="text-xs text-muted">Envia um resumo do dia para o destinatário configurado. Em modo simulado, só registra log.</p>
        <button class="btn" onclick="RP.action({action:'send_test_whatsapp'}).then(r=>{ RP.toast(r.message||'ok', r.ok?'success':'error'); if(r.ok) setTimeout(()=>location.reload(),900); })">Enviar resumo do dia</button>
    </div>
    <div class="card">
        <h3 class="card-title">Configurações</h3>
        <p class="text-xs text-muted">Hora do lembrete, telefone, ligar/desligar.</p>
        <a class="btn btn-ghost" href="/index.php?r=settings">Abrir configurações</a>
    </div>
</div>

<div class="card">
    <h3 class="card-title">Histórico</h3>
    <?php if (empty($logs)): ?>
        <div class="empty"><div class="emoji">🔕</div><div class="title">Sem envios ainda</div></div>
    <?php else: ?>
    <table class="table">
        <thead><tr><th>Quando</th><th>Tipo</th><th>Para</th><th>Status</th><th>Mensagem</th></tr></thead>
        <tbody>
        <?php foreach ($logs as $l): ?>
            <tr>
                <td><?= e((new DateTimeImmutable($l['created_at']))->format('d/m H:i')) ?></td>
                <td><span class="badge"><?= e($l['kind']) ?></span></td>
                <td><?= e($l['recipient']) ?></td>
                <td><span class="badge badge-status-<?= $l['status']==='sent'?'done':($l['status']==='failed'?'late':'pending') ?>"><?= e($l['status']) ?></span></td>
                <td style="max-width:500px"><div class="text-xs text-soft" style="white-space:pre-wrap"><?= e(mb_strimwidth($l['payload'], 0, 260, '…')) ?></div>
                    <?php if (!empty($l['error_message'])): ?>
                        <div class="text-xs" style="color:var(--danger)"><?= e($l['error_message']) ?></div>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
