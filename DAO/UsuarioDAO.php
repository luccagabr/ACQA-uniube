<?php

namespace App\DAO;

use App\Core\Database;
use App\Models\Usuario;
use PDO;

// Padrão de projeto: DAO (Data Access Object)
// Concentra todo o SQL relacionado a usuários. Controller e Model
// não sabem (e não precisam saber) como os dados são salvos.
class UsuarioDAO {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function create(Usuario $usuario) {
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':nome' => $usuario->nome,
            ':email' => $usuario->email,
            ':senha' => $usuario->senha
        ]);
        return $this->conn->lastInsertId();
    }

    public function buscarPorEmail($email) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
