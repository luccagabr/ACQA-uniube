<?php

namespace App\Controllers;

use App\DAO\TarefaDAO;
use App\Core\Auth;

class DashboardController {

    public function index() {
        Auth::exigirLogin();

        $dao = new TarefaDAO();
        $tarefas = $dao->listarPorUsuario(Auth::id());

        $totalTarefas = count($tarefas);
        $pendentes = 0;
        foreach ($tarefas as $t) {
            if ($t['status'] === 'pendente') {
                $pendentes++;
            }
        }
        $concluidas = $totalTarefas - $pendentes;

        require __DIR__ . '/../Views/dashboard.php';
    }
}
