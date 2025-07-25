<?php

namespace App\Controllers;

require_once "../../vendor/autoload.php";

class CadastroContatoController
{
    private $nome;
    private $telefone;
    private $email;

    public function setNome($nome)
    {
        $this->nome = $nome;
    }
    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function getNome()
    {
        return $this->nome;
    }
    public function getTelefone()
    {
        return $this->telefone;
    }
    public function getEmail()
    {
        return $this->email;
    }

    public function dados()
    {
        $this->nome = filter_var(mb_convert_case(mb_strtolower($_POST["nome"]), MB_CASE_TITLE, "UTF-8"), FILTER_SANITIZE_SPECIAL_CHARS);
        $this->telefone = filter_var($_POST["telefone"], FILTER_SANITIZE_SPECIAL_CHARS);
        $this->email = filter_var($_POST["email"], FILTER_SANITIZE_SPECIAL_CHARS);

        if (filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            return true;
        }

        return false;
    }
}