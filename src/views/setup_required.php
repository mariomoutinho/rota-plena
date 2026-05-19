<?php
// Friendly first-run screen when the database isn't reachable / hasn't been imported.
$dbErr = $GLOBALS['db_error'] ?? 'Conexão indisponível.';
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Rota Plena · Configuração necessária</title>
<link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="setup-screen">
    <div class="card">
        <h2 style="margin-top:0">Quase lá</h2>
        <p>A Rota Plena ainda não consegue se conectar ao banco de dados. Em geral isso acontece porque o MySQL não está rodando, o banco não foi criado, ou as credenciais do <code>.env</code> não conferem.</p>

        <p><strong>Detalhe técnico:</strong></p>
        <pre><?= e($dbErr) ?></pre>

        <p>Faça estes 4 passos:</p>
        <ol>
            <li>Copie <code>.env.example</code> para <code>.env</code> e ajuste credenciais.</li>
            <li>Crie o banco e importe o schema + seed:
                <pre>php database/install.php</pre>
            </li>
            <li>Recarregue esta página.</li>
            <li>Entre com o usuário inicial criado pelo install.</li>
        </ol>
    </div>
</div>
</body>
</html>
