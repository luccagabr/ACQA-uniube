<?php $erro = $_GET['erro'] ?? null; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro - Lista de Tarefas</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<div class="auth-box">
    <h2>Criar conta</h2>

    <?php if ($erro === 'campos'): ?>
        <p class="erro">Preencha todos os campos.</p>
    <?php elseif ($erro === 'email_existe'): ?>
        <p class="erro">Esse e-mail já está cadastrado.</p>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/cadastro">
        <label>Nome
            <input type="text" name="nome" required>
        </label>
        <label>E-mail
            <input type="email" name="email" required>
        </label>
        <label>Senha
            <input type="password" name="senha" required>
        </label>
        <button type="submit">Cadastrar</button>
    </form>

    <p>Já tem conta? <a href="<?= BASE_URL ?>/login">Entrar</a></p>
</div>
</body>
</html>
