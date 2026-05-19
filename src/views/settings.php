<div class="page-header">
    <div>
        <h1 class="page-title">Configurações</h1>
        <div class="page-subtitle">Perfil, preferências e notificações.</div>
    </div>
</div>

<div class="grid grid-2 mb-24">
    <div class="card">
        <h3 class="card-title">Perfil e preferências</h3>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_settings">
            <div class="form-row"><label>Nome</label><input type="text" name="name" value="<?= e($user['name']) ?>" required></div>
            <div class="form-row-h">
                <div class="form-row"><label>Telefone (perfil)</label><input type="text" name="phone" value="<?= e($user['phone']) ?>"></div>
                <div class="form-row"><label>Fuso horário</label>
                    <select name="timezone">
                        <?php foreach (['America/Recife','America/Sao_Paulo','America/Manaus','UTC'] as $tz): ?>
                            <option value="<?= e($tz) ?>" <?= $user['timezone']===$tz?'selected':'' ?>><?= e($tz) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row-h">
                <div class="form-row"><label>Tema</label>
                    <select name="theme">
                        <option value="light" <?= $user['theme']==='light'?'selected':'' ?>>Claro</option>
                        <option value="dark"  <?= $user['theme']==='dark' ?'selected':'' ?>>Escuro</option>
                    </select>
                </div>
                <div class="form-row"><label>Meta diária padrão</label><input type="number" min="1" name="daily_goal" value="<?= (int)$user['daily_goal'] ?>"></div>
                <div class="form-row"><label>Meta semanal padrão</label><input type="number" min="1" name="weekly_goal" value="<?= (int)$user['weekly_goal'] ?>"></div>
            </div>

            <h3 class="card-title mt-24">Notificações WhatsApp</h3>
            <div class="form-row-h">
                <div class="form-row"><label>Telefone destinatário</label>
                    <input type="text" name="phone_recipient" value="<?= e($settings['phone_recipient']) ?>" placeholder="+5581992579809">
                </div>
                <div class="form-row"><label>Hora do lembrete</label>
                    <input type="time" name="daily_reminder_time" value="<?= e(substr($settings['daily_reminder_time'] ?? '07:30:00',0,5)) ?>">
                </div>
            </div>
            <div class="form-row" style="display:flex;flex-direction:column;gap:6px;background:var(--bg-soft);padding:12px 14px;border-radius:12px">
                <label><input type="checkbox" name="daily_enabled" value="1" <?= !empty($settings['daily_enabled'])?'checked':'' ?>> Enviar lembrete diário</label>
                <label><input type="checkbox" name="late_alerts_enabled" value="1" <?= !empty($settings['late_alerts_enabled'])?'checked':'' ?>> Avisar sobre tarefas atrasadas</label>
                <label><input type="checkbox" name="eod_summary_enabled" value="1" <?= !empty($settings['eod_summary_enabled'])?'checked':'' ?>> Enviar resumo de fechamento do dia</label>
                <label><input type="checkbox" name="weekly_celebration" value="1" <?= !empty($settings['weekly_celebration'])?'checked':'' ?>> Mensagem comemorativa semanal</label>
                <label><input type="checkbox" name="simulated_mode" value="1" <?= !empty($settings['simulated_mode'])?'checked':'' ?>> Modo simulado (não chama a API real)</label>
            </div>

            <div class="modal-actions" style="justify-content:flex-start">
                <button class="btn">Salvar</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3 class="card-title">Alterar senha</h3>
        <form method="post" action="/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="change_password">
            <div class="form-row"><label>Senha atual</label><input type="password" name="current_password" required></div>
            <div class="form-row"><label>Nova senha (mín. 8 caracteres)</label><input type="password" name="new_password" required minlength="8"></div>
            <button class="btn">Alterar senha</button>
        </form>

        <div class="divider"></div>
        <h3 class="card-title">Integração WhatsApp</h3>
        <p class="text-xs text-muted">As credenciais ficam apenas no <code>.env</code> do servidor — nunca no frontend.</p>
        <ul class="text-sm text-soft" style="padding-left:20px">
            <li>Obtenha um <code>ACCESS_TOKEN</code> e o <code>PHONE_NUMBER_ID</code> no Meta Business → WhatsApp.</li>
            <li>Aprove um template (por exemplo, <code>rota_plena_daily</code>) na conta business.</li>
            <li>Edite o <code>.env</code> com esses valores e mude <code>WHATSAPP_MODE=live</code>.</li>
            <li>Desligue o "Modo simulado" acima e teste pelo botão "Disparar agora" na página Notificações.</li>
        </ul>
    </div>
</div>
