<?php

namespace App\Models;

class Tarefa {
    public $id;
    public $usuario_id;
    public $titulo;
    public $descricao;
    public $status;

    public function __construct($id = null, $usuario_id = null, $titulo = '', $descricao = '', $status = 'pendente') {
        $this->id = $id;
        $this->usuario_id = $usuario_id;
        $this->titulo = $titulo;
        $this->descricao = $descricao;
        $this->status = $status;
    }
}
