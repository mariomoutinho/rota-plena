<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="auth-shell">
    <aside class="auth-hero">
        <div class="brand" style="border:0;padding:0">
            <div class="logo-mark">RP</div>
            <div class="brand-text">
                <div class="name">Rota Plena</div>
                <div class="sub">Painel de execução da transição para Gestão em TI</div>
            </div>
        </div>
        <div>
            <h1>Estratégia em execução,<br>não apenas planejamento.</h1>
            <p>Cada tarefa concluída encurta a distância entre a próxima vaga e o seu próximo capítulo profissional. Constância vence pressa.</p>
        </div>
        <div style="font-size:13px;color:#cdd6f7;opacity:.85">
            “Você não está apenas planejando sua transição — está construindo ela.”
        </div>
    </aside>

    <div class="auth-form-wrap">
        <div class="card auth-card">
            <h2>Entrar</h2>
            <div class="sub">Acesse o seu painel de execução.</div>
            <?php if ($err): ?>
                <div class="toast error" style="margin-bottom:14px;"><?= e($err) ?></div>
            <?php endif; ?>
            <form method="post" action="/login.php">
                <?= csrf_field() ?>
                <div class="form-row">
                    <label for="email">E-mail</label>
                    <input id="email" type="email" name="email" required autofocus value="<?= e($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-row">
                    <label for="password">Senha</label>
                    <input id="password" type="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-block">Entrar</button>
            </form>
            <p class="text-xs text-muted mt-16" style="text-align:center">
                Esqueceu a senha? Recupere via <code>database/install.php</code> com a nova senha no <code>.env</code>.
            </p>
        </div>
    </div>
</div>
</body>
</html>
