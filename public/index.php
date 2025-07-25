<!DOCTYPE html>
<html lang="pt-br">

<head>
    <?php require_once "../views/includes/head.php"; ?>
    <link rel="stylesheet" href="/public/assets/css/cadastroPage.css">
    <title>Contatos</title>
</head>

<body>
    <main class="w-100 d-flex justify-content-center align-items-center flex-column gap-3">
        <h3 class="w-100 text-center">Contatos</h3>
        <div>
            <?php
            session_start();

            require_once __DIR__ . '/../vendor/autoload.php';

            use App\Handlers\MostrarContatosHandler;
            use App\Handlers\ExcluirContatoHandler;

            // Verifica se quer excluir
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_para_excluir'])) {
                $id = (int) $_POST['id_para_excluir'];
                $excluir = new ExcluirContatoHandler();
                $excluir->excluirContato($id);

                // Redireciona para evitar reenviar o formulário
                header("Location: /public/index.php");
                exit();
            }

            // Verifica se clicou em Editar
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_para_editar'])) {
                $_SESSION['id-edit'] = $_POST['id_para_editar'];
                $_SESSION['name-edit'] = $_POST['nome_para_editar'];
                $_SESSION['phone-edit'] = $_POST['telefone_para_editar'];
                $_SESSION['email-edit'] = $_POST['email_para_editar'];

                header("Location: /views/pages/EditarPage.php");
                exit();
            }

            $mostrar = new MostrarContatosHandler();
            $mostrar->mostrarContatos();
            ?>
        </div>

        <a class="criarContatoBtn" href="/views/pages/CadastroPage.php">Novo contato</a>
    </main>
    <?php require_once __DIR__ . '/../views/includes/scripts.php';
    ?>
</body>

</html>