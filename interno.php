<?php
// Inclui a conexão e a classe Post
require_once('app/model/Post.php'); // Caminho para o modelo Post (ajuste conforme necessário)

// Verifica se o parâmetro 'id' foi passado via GET
if (isset($_GET['id'])) {
    $id_post = $_GET['id'];

    // Instancia o objeto Post
    $postModel = new Post();

    // Chama a função buscarPorId para pegar as informações do post
    $post = $postModel->buscarPorId($id_post);

    // Verifica se o post foi encontrado
    if ($post) {
        // Exibe os detalhes do post
        ?>
        <!DOCTYPE html>
        <html lang="pt-br">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Post Detalhado</title>
        </head>
        <body>
            <h1>Detalhes do Post</h1>
            <h2><?php echo htmlspecialchars($post->getTitulo()); ?></h2>
            <p><strong>ID do Post:</strong> <?php echo htmlspecialchars($post->getId()); ?></p>
            <p><strong>Autor (ID do usuário):</strong> <?php echo htmlspecialchars($post->getIdUsuario()); ?></p>
            <p><strong>Data de Publicação:</strong> <?php echo htmlspecialchars($post->getData()); ?></p>
            <p><strong>Texto Completo:</strong></p>
            <p><?php echo nl2br(htmlspecialchars($post->getTexto())); ?></p>
            <a href="index.php">Voltar para a lista de posts</a> 
        </body>
        </html>
        <?php
    } else {
        // Se o post não for encontrado
        echo '<p>Post não encontrado.</p>';
    }
} else {
    // Se o parâmetro 'id' não for passado
    echo '<p>ID do post não fornecido.</p>';
}
?>
