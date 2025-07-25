<?php

namespace App\Handlers;

use App\Core\Conexao;

class ExcluirContatoHandler
{
    public function excluirContato($id)
    {
        $conn = Conexao::conexao();

        try {
            $stmt = $conn->prepare("DELETE FROM `contatos` WHERE `id` = :id");
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            header("Location: /public/index.php");
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }
}