<?php
// Inicie a sessão para verificar se o usuário está logado
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publique seu post!</title>
</head>
<body>
<main>
    <h2>Publique um post novo</h2>
    <form method="post" action="./app/controller/post.php">
        <label for="input-titulo">Título:</label>
        <input type="text" name="titulo" id="input-titulo" required>
        <br>
        
        <label for="input-texto">Texto:</label>
        <textarea name="texto" id="input-texto" required></textarea>
        <br>

        <input type="hidden" name="op" value="cadastrar">
        <input type="hidden" name="id_usuario" value="<?php echo $_SESSION['id_usuario']; ?>"> <!-- Aqui você pode passar o ID do usuário autenticado -->
        <button type="submit">Publicar</button>
    </form>
</main>
</body>
</html>
