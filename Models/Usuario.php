<?php

namespace App\Models;

class Usuario {
    public $id;
    public $nome;
    public $email;
    public $senha;

    public function __construct($id = null, $nome = '', $email = '', $senha = '') {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
    }
}
