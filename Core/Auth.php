<?php

namespace App\Core;

// Classe utilitária responsável por toda a regra de sessão/autenticação.
// Mantém esse assunto fora dos Controllers (cada classe com uma responsabilidade).
class Auth {

    public static function login($id, $nome) {
        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario_nome'] = $nome;
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }

    public static function isLogado() {
        return isset($_SESSION['usuario_id']);
    }

    public static function id() {
        return $_SESSION['usuario_id'] ?? null;
    }

    public static function nome() {
        return $_SESSION['usuario_nome'] ?? '';
    }

    // Usado no início de qualquer página que exija usuário logado
    public static function exigirLogin() {
        if (!self::isLogado()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }
}
