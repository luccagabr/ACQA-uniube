<?php

namespace App\Controllers;

use App\DAO\UsuarioDAO;
use App\Models\Usuario;
use App\Core\Auth;

class AuthController {

    // Decide para onde mandar o visitante que acessa a raiz do site
    public function home() {
        if (Auth::isLogado()) {
            header('Location: ' . BASE_URL . '/dashboard');
        } else {
            header('Location: ' . BASE_URL . '/login');
        }
        exit;
    }

    public function telaCadastro() {
        require __DIR__ . '/../Views/auth/cadastro.php';
    }

    public function telaLogin() {
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function cadastro() {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($nome === '' || $email === '' || $senha === '') {
            header('Location: ' . BASE_URL . '/cadastro?erro=campos');
            exit;
        }

        $dao = new UsuarioDAO();

        if ($dao->buscarPorEmail($email)) {
            header('Location: ' . BASE_URL . '/cadastro?erro=email_existe');
            exit;
        }

        // Nunca salvamos a senha em texto puro: bcrypt via password_hash()
        $senhaHash = password_hash($senha, PASSWORD_BCRYPT);

        $usuario = new Usuario(null, $nome, $email, $senhaHash);
        $dao->create($usuario);

        header('Location: ' . BASE_URL . '/login?sucesso=1');
        exit;
    }

    public function login() {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $dao = new UsuarioDAO();
        $usuario = $dao->buscarPorEmail($email);

        // password_verify compara a senha digitada com o hash bcrypt salvo no banco
        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            header('Location: ' . BASE_URL . '/login?erro=1');
            exit;
        }

        Auth::login($usuario['id'], $usuario['nome']);
        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }

    public function logout() {
        Auth::logout();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
