<?php

session_start();

// Caminho do projeto dentro do htdocs. Se você renomear a pasta
// "lista-tarefas", troque o valor abaixo (e só aqui).
define('BASE_URL', '/lista-tarefas/public');

// Autoloader simples baseado em namespaces: App\Pasta\Classe -> /Pasta/Classe.php
spl_autoload_register(function ($class) {
    $prefixo = 'App\\';
    if (strpos($class, $prefixo) !== 0) {
        return;
    }
    $caminhoRelativo = str_replace('\\', '/', substr($class, strlen($prefixo)));
    $arquivo = dirname(__DIR__) . '/' . $caminhoRelativo . '.php';
    if (file_exists($arquivo)) {
        require_once $arquivo;
    }
});

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\TarefaController;

$router = new Router();

// Página inicial
$router->get('/', [AuthController::class, 'home']);

// Cadastro e login
$router->get('/cadastro', [AuthController::class, 'telaCadastro']);
$router->post('/cadastro', [AuthController::class, 'cadastro']);
$router->get('/login', [AuthController::class, 'telaLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

// Dashboard
$router->get('/dashboard', [DashboardController::class, 'index']);

// CRUD de tarefas
$router->get('/tarefas', [TarefaController::class, 'tela']);
$router->get('/tarefas/listar', [TarefaController::class, 'listar']);
$router->post('/tarefas', [TarefaController::class, 'store']);
$router->post('/tarefas/atualizar', [TarefaController::class, 'update']);
$router->post('/tarefas/excluir', [TarefaController::class, 'destroy']);

$router->run();
