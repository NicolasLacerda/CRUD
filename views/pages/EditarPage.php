<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <?php require_once "../../views/includes/head.php"; ?>
    <link rel="stylesheet" href="/public/assets/css/cadastroPage.css">
    <title>Cadastro</title>
</head>

<body>
    <main class="w-100 d-flex justify-content-center align-items-center">
        <form class="form-control d-flex flex-column w-25 gap-3 " action="/src/Handlers/EditarContatoHandler.php"
            method="post">
            <h3 class="w-100 text-center">Editar</h3>
            <input type='hidden' name='id' value="<?= htmlspecialchars($_SESSION['id-edit'] ?? '') ?>" required>
            <input type="text" name="nome" placeholder="Nome completo"
                value="<?= htmlspecialchars($_SESSION['name-edit'] ?? '') ?>" required>

            <input type="tel" name="telefone" placeholder="Telefone"
                value="<?= htmlspecialchars($_SESSION['phone-edit'] ?? '') ?>" required>

            <input type="email" name="email" placeholder="Email"
                value="<?= htmlspecialchars($_SESSION['email-edit'] ?? '') ?>" required>
            <button type="submit" value="send">Editar</button>
        </form>
    </main>
    <?php require_once "/views/includes/scripts.php"; ?>
</body>

</html>