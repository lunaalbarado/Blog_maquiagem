<?php
// Inicie a sessão para verificar se o usuário está logado
session_start();

// Verifique se o usuário está logado
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php'); // Redireciona para a página de login se não estiver logado
    exit();
}

// Inclua a conexão com o banco de dados e as classes necessárias
require_once('./app/model/Conexao.php');
require_once('./app/model/Post.php');
require_once('./app/model/Usuario.php');

// Criando objetos para obter os dados do usuário e seus posts
$conexao = new Conexao();
$usuario = new Usuario();
$usuario->setId($_SESSION['id_usuario']);
$usuario_info = $usuario->buscarPorId($_SESSION['id_usuario']);

$post = new Post();
$posts = $post->buscarTodos($_SESSION['id_usuario']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Pós-Login</title>
    <!-- Importando Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            
            
            <a class="navbar-brand" href="index.php">Blog Pessoal</a>
            <a class="btn btn-danger" href="./app/controller/autenticacao.php?op=logout">Sair</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card p-4 shadow">
            <h1 class="text-center">Bem-vindo ao seu Blog!</h1>
            
            <div class="mt-3">
                <p><strong>Nome:</strong> <?php echo htmlspecialchars($usuario_info->getNome()); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario_info->getEmail()); ?></p>
            </div>
        </div>

        <h2 class="mt-5">Seus Posts</h2>
        <li><a href="criar_post.php">Cadastre posts novos
        </a> | </li>

        <?php if (!empty($posts)) : ?>
            <div class="row mt-3">
                <?php foreach ($posts as $post) : ?>
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title"><?php echo $post->getTitulo(); ?></h3>
                                <p class="text-muted"><strong>Publicado em:</strong> <?php echo htmlspecialchars($post->getData()); ?></p>
                                <p class="card-text"><?php echo nl2br(htmlspecialchars($post->getTexto())); ?></p>
                                <p class="text-muted"><strong><a href="./app/controller/post.php?op=ver&id=<?php echo $post->getId();?>"> ver mais:</a></strong></p>
                                <p class="text-muted"><strong><a href="./app/controller/post.php?op=editar&id=<?php echo $post->getId();?>"> Editar</a></strong></p>
                                <p class="text-muted"><strong><a href="./app/controller/post.php?op=excluir&id=<?php echo $post->getId();?>"> Excluir</a></strong></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="mt-3 alert alert-warning">Você ainda não escreveu nenhum post.</p>
        <?php endif; ?>
    </div>

    <!-- Importando Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
