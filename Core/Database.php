<?php

namespace App\Core;

use PDO;
use PDOException;

// Padrão de projeto: SINGLETON
// Garante que existe sempre UMA única conexão PDO com o banco,
// reaproveitada por todos os DAOs da aplicação.
class Database {
    private static $instance = null;
    private $connection;

    // Ajuste usuário/senha conforme o seu MySQL do XAMPP (padrão: root e senha vazia)
    private $host = 'localhost';
    private $dbname = 'lista_tarefas_db';
    private $username = 'root';
    private $password = '';

    private function __construct() {
        try {
            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }
}
