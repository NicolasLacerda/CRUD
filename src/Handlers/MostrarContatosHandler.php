<?php

namespace App\Handlers;

use App\Core\Conexao;

class MostrarContatosHandler
{
    public function mostrarContatos()
    {
        $conn = Conexao::conexao();

        try {
            $smtp = $conn->prepare("SELECT * FROM `contatos`");
            $smtp->execute();

            $users = $smtp->fetchAll(\PDO::FETCH_ASSOC);

            if (count($users) > 0) {
                foreach ($users as $user) {
                    echo "<div class='blocoDeContato'>" .
                        "<div>" . "ID: " . $user["id"] . " -> Nome: " . $user["name"] . " / " . "</div>" .
                        "<div>" . "Telefone: " . $user["phone"] . " / " . "</div>" .
                        "<div>" . "Email: " . $user["email"] . ' /' . "</div>" .
                        "<form method='post' action='/public/index.php' style='display:inline;'>
                            <input type='hidden' name='id_para_excluir' value='{$user["id"]}'>
                            <button type='submit'>Excluir</button>
                        </form>" .
                        "<form method='post' action='/public/index.php' style='display:inline;'>
                            <input type='hidden' name='id_para_editar' value='{$user["id"]}'>
                            <input type='hidden' name='nome_para_editar' value='{$user["name"]}'>
                            <input type='hidden' name='telefone_para_editar' value='{$user["phone"]}'>
                            <input type='hidden' name='email_para_editar' value='{$user["email"]}'>
                            <button type='submit'>Editar</button>
                        </form>"  .
                        "</div>";
                }
            } else {
                echo "Não há contatos no banco de dados";
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }
}