<?php

namespace App\Handlers;

require_once "../../vendor/autoload.php";

use App\Controllers\CadastroContatoController;
use App\Core\Conexao;

class CadastroContatoHandler
{
    public function enviarContato()
    {
        $dados = new CadastroContatoController();
        $conn = Conexao::conexao();

        if ($dados->dados()) {
            try {
                $smtp = $conn->prepare("INSERT INTO `contatos`(`name`, `phone`, `email`) VALUES (:nome,:telefone,:email)");

                if ($smtp->execute([
                    ":nome" => $dados->getNome(),
                    ":telefone" => $dados->getTelefone(),
                    ":email" => $dados->getEmail()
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
}

$cadastro = new CadastroContatoHandler();
$cadastro->enviarContato();