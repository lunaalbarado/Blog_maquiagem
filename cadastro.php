<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>PHPHerois Arena - Cadastre-se</title>
    <link rel="stylesheet" type="text/css" href="./assets/css/estilos.css" />
</head>
<body>

    <main>
        <h2>Se cadastre-se no melhor portal de PvP de Herois da Galáxia</h2>
        <form method="post" action="./app/controller/usuario.php">
            <label for="input-nome">Nome:<label>
            <input type="text" name="nome" id="input-nome">
            <br>
            <label for="input-email">E-mail:<label>
            <input type="email" name="email" id="input-email" required>
            <br>
            <label for="input-senha">Senha:<label>
            <input type="password" name="senha" id="input-senha" required>
            <br>
            <input type="hidden" name="op" value="cadastrar">
            <button>Dá-lhe</button>
        </form>
    </main>
</body>
</html>