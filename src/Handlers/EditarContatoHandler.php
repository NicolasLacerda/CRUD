<?php

namespace App\Handlers;

session_start();

require_once "../../vendor/autoload.php";

use App\Controllers\CadastroContatoController;
use App\Core\Conexao;

class EditarContatoHandler
{
    private $id;
    private $nome;
    private $telefone;
    private $email;

    public function __construct()
    {
        $this->id = $_SESSION['id-edit'] ?? null;
        $this->nome = $_POST['nome'] ?? '';
        $this->telefone = $_POST['telefone'] ?? '';
        $this->email = $_POST['email'] ?? '';
    }

    public function editarContato()
    {
        $conn = Conexao::conexao();

        try {
            $smtp = $conn->prepare(" UPDATE `contatos` SET `name`= :nome,`phone`= :telefone,`email`= :email WHERE id = :id");

            if ($smtp->execute([
                ":id" => $this->id,
                ":nome" => $this->nome,
                ":telefone" => $this->telefone,
                ":email" => $this->email
            ])) {
                header("Location: /public/index.php");
            } else {
                echo "Envio do contato falhou!";
            };
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }
}

$editar = new EditarContatoHandler();
$editar->editarContato();