<?php

namespace App\DAO;

use App\Core\Database;
use App\Models\Tarefa;
use PDO;

// Padrão de projeto: DAO (Data Access Object)
// Mesma ideia do UsuarioDAO, agora para a tabela "tarefas".
class TarefaDAO {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function create(Tarefa $tarefa) {
        $sql = "INSERT INTO tarefas (usuario_id, titulo, descricao, status)
                VALUES (:usuario_id, :titulo, :descricao, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':usuario_id' => $tarefa->usuario_id,
            ':titulo' => $tarefa->titulo,
            ':descricao' => $tarefa->descricao,
            ':status' => $tarefa->status
        ]);
        return $this->conn->lastInsertId();
    }

    // Lista somente as tarefas do usuário logado
    public function listarPorUsuario($usuario_id) {
        $sql = "SELECT * FROM tarefas WHERE usuario_id = :usuario_id ORDER BY criado_em DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':usuario_id' => $usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id, $usuario_id) {
        $sql = "SELECT * FROM tarefas WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id, ':usuario_id' => $usuario_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // O "AND usuario_id = :usuario_id" impede que um usuário altere tarefa de outro
    public function update(Tarefa $tarefa) {
        $sql = "UPDATE tarefas SET titulo = :titulo, descricao = :descricao, status = :status
                WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id' => $tarefa->id,
            ':usuario_id' => $tarefa->usuario_id,
            ':titulo' => $tarefa->titulo,
            ':descricao' => $tarefa->descricao,
            ':status' => $tarefa->status
        ]);
    }

    public function delete($id, $usuario_id) {
        $sql = "DELETE FROM tarefas WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id, ':usuario_id' => $usuario_id]);
    }
}
