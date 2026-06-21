<?php
$erro = $_GET['erro'] ?? null;
$sucesso = $_GET['sucesso'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login - Lista de Tarefas</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<div class="auth-box">
    <h2>Entrar</h2>

    <?php if ($sucesso): ?>
        <p class="sucesso">Cadastro realizado! Faça login.</p>
    <?php endif; ?>
    <?php if ($erro): ?>
        <p class="erro">E-mail ou senha inválidos.</p>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/login">
        <label>E-mail
            <input type="email" name="email" required>
        </label>
        <label>Senha
            <input type="password" name="senha" required>
        </label>
        <button type="submit">Entrar</button>
    </form>

    <p>Não tem conta? <a href="<?= BASE_URL ?>/cadastro">Cadastre-se</a></p>
</div>
</body>
</html>
