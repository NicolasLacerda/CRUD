<!DOCTYPE html>
<html lang="pt-br">

<head>
    <?php require_once "../../views/includes/head.php"; ?>
    <link rel="stylesheet" href="/public/assets/css/cadastroPage.css">
    <title>Cadastro</title>
</head>

<body>
    <main class="w-100 d-flex justify-content-center align-items-center">
        <form class="form-control d-flex flex-column w-25 gap-3 " action="/src/Handlers/CadastroContatoHandler.php"
            method="post">
            <h3 class="w-100 text-center">Cadastrar</h3>
            <input type="text" name="nome" placeholder="Nome completo" required>
            <input type="tel" name="telefone" placeholder="Telefone" required>
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit" value="send">Cadastrar</button>
        </form>
    </main>
    <?php require_once "/views/includes/scripts.php"; ?>
</body>

</html>