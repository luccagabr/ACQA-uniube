<?php

namespace App\Controllers;

use App\DAO\TarefaDAO;
use App\Models\Tarefa;
use App\Core\Auth;

// CRUD completo de tarefas: criar, listar, atualizar e excluir.
class TarefaController {

    public function tela() {
        Auth::exigirLogin();
        require __DIR__ . '/../Views/tarefas/index.php';
    }

    // Retorna a lista de tarefas do usuário logado em JSON (consumido via fetch no JS da view)
    public function listar() {
        Auth::exigirLogin();
        $dao = new TarefaDAO();
        header('Content-Type: application/json');
        echo json_encode($dao->listarPorUsuario(Auth::id()));
    }

    public function store() {
        Auth::exigirLogin();
        $tarefa = new Tarefa(
            null,
            Auth::id(),
            $_POST['titulo'] ?? '',
            $_POST['descricao'] ?? '',
            $_POST['status'] ?? 'pendente'
        );
        $dao = new TarefaDAO();
        $id = $dao->create($tarefa);
        header('Content-Type: application/json');
        echo json_encode(['id' => $id]);
    }

    public function update() {
        Auth::exigirLogin();
        $tarefa = new Tarefa(
            $_POST['id'] ?? null,
            Auth::id(),
            $_POST['titulo'] ?? '',
            $_POST['descricao'] ?? '',
            $_POST['status'] ?? 'pendente'
        );
        $dao = new TarefaDAO();
        $dao->update($tarefa);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'atualizado']);
    }

    public function destroy() {
        Auth::exigirLogin();
        $id = $_POST['id'] ?? null;
        $dao = new TarefaDAO();
        $dao->delete($id, Auth::id());
        header('Content-Type: application/json');
        echo json_encode(['status' => 'excluido']);
    }
}
