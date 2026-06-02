<?php
session_start();
if(!isset($_SESSION['logado'])){
    header('Location: index.php?sucesso=0');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Post</title>
</head>
<body>

<form method="post" action="./post.php">
    <label for="input-titulo">Titulo</label>
    <input type="text" name="titulo" id="input-titulo" value="<?php echo ($post->getTitulo()); ?>" required>
    <br>
   
    <label for="input-texto">Texto</label>
    <textarea name="texto" id="input-texto" required><?php echo ($post->getTexto()); ?></textarea>
    <br>
    <input type="hidden" name="op" value="atualizar">
    <input type="hidden" name="id" value="<?php echo $post->getId(); ?>" required>
    <button>Salvar</button>
</form>    

</body>
</html>
