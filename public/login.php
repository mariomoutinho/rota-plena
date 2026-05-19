<?php
require __DIR__ . '/../src/bootstrap.php';

if (!Db::ok()) {
    require __DIR__ . '/../src/views/setup_required.php';
    exit;
}

if (Auth::check()) redirect('/index.php');

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $err = 'Sessão expirada. Tente novamente.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $pass  = (string)($_POST['password'] ?? '');
        if (Auth::attempt($email, $pass)) {
            redirect('/index.php');
        }
        $err = 'E-mail ou senha incorretos.';
    }
}
$pageTitle = 'Entrar — Rota Plena';
require __DIR__ . '/../src/views/login.php';
