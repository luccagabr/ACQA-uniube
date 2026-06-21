<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Dashboard - Lista de Tarefas</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<div class="container">
    <div class="topbar">
        <h2>Olá, <?= htmlspecialchars(\App\Core\Auth::nome()) ?></h2>
        <a href="<?= BASE_URL ?>/logout">Sair</a>
    </div>

    <div class="cards">
        <div class="card"><strong><?= $totalTarefas ?></strong>Total de tarefas</div>
        <div class="card"><strong><?= $pendentes ?></strong>Pendentes</div>
        <div class="card"><strong><?= $concluidas ?></strong>Concluídas</div>
    </div>

    <a class="btn-link" href="<?= BASE_URL ?>/tarefas">Gerenciar minhas tarefas »</a>

    <h3>Últimas tarefas</h3>
    <table>
        <thead>
            <tr><th>Título</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php if (empty($tarefas)): ?>
                <tr><td colspan="2">Nenhuma tarefa cadastrada ainda.</td></tr>
            <?php else: ?>
                <?php foreach (array_slice($tarefas, 0, 5) as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['titulo']) ?></td>
                        <td><?= $t['status'] === 'pendente' ? 'Pendente' : 'Concluída' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
