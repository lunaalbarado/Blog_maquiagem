<?php
// Certifique-se de incluir o arquivo do modelo onde a classe Post está definida
require_once('./app/model/Post.php');
// Inicie a sessão para verificar se o usuário está logado
session_start();
// Instancia o objeto da classe Post
$Post = new Post(); // Certifique-se de que a classe Post está correta e tem o método mostrar()

// Chama o método mostrar para pegar os posts
$posts = $Post->mostrar();
?>  <html>
   <style>
        /* Reset básico para evitar diferenças entre navegadores */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Estilizando o corpo da página */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        /* Estilo do cabeçalho */
        header {
            text-align: center;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 3em;
            color: #2c3e50;
        }

        /* Estilizando a navegação */
        nav {
            background-color: #34495e;
            padding: 10px 0;
            margin-bottom: 20px;
        }

        nav ul {
            list-style-type: none;
            text-align: center;
        }

        nav ul li {
            display: inline;
            margin: 0 15px;
        }

        nav ul li a {
            color: #ecf0f1;
            text-decoration: none;
            font-size: 1.2em;
        }

        nav ul li a:hover {
            color: #1abc9c;
        }

        /* Estilo do formulário de login */
        form {
            display: inline-block;
            text-align: center;
        }

        input[type="email"], input[type="password"] {
            padding: 8px;
            margin: 5px;
            width: 200px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 10px 20px;
            background-color: #1abc9c;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.2em;
        }

        button:hover {
            background-color: #16a085;
        }

        /* Estilo do conteúdo principal */
        main {
            text-align: center;
            margin-bottom: 20px;
        }

        main p {
            font-size: 1.5em;
            color: #2c3e50;
        }

        /* Estilo do rodapé */
        footer {
            text-align: center;
            font-size: 0.9em;
            color: #7f8c8d;
        }

        footer a {
            color: #7f8c8d;
            text-decoration: none;
        }

        footer a:hover {
            color: #1abc9c;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            nav ul li {
                display: block;
                margin-bottom: 10px;
            }

            input[type="email"], input[type="password"] {
                width: 100%;
                margin: 5px 0;
            }

            button {
                width: 100%;
            }
        }
    </style>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Blog | Makeup</title>
    <style>
        /* Seu estilo aqui */
    </style>
</head>
<body>
    <header>
        <h1>Cuidados</h1>
        <h2>Blog</h2>
    </header>
    <nav>
        <ul>
            <li><a href="index.php">Home</a> | </li>
            <li><a href="lista-personagens.php">Dashboard</a> | </li>
            <li><a href="cadastro.php">Cadastre-se!</a> | </li>
            <?php 
  if(!isset($_SESSION['logado'])) {

          
            
            ?>
            <li>
                <form method="post" action="./app/controller/autenticacao.php">
                    <input type="email" name="email" placeholder="e-mail" size="10" required> | 
                    <input type="password" name="senha" placeholder="senha" size="10" required>
                    <button>Login</button>
                    <input type="hidden" name="op" value="login">
                </form>
            </li>
 <?php }else{
    ?>
    <li>
        <a href="./app/controller/autenticacao.php?op=logout">Logout</a>
    </li>

<?php }

?>
        </ul>        
    </nav>
    <main>
        <p>Sejam bem vindos!</p>
        <?php
// Exibe todos os posts
foreach ($posts as $post) {
    echo "Título: <h2>" . htmlspecialchars($post->titulo) .  "</h2>";
    echo "Texto: <p>" . htmlspecialchars(substr($post->texto, 0, 50)) . "</p>";


    echo "Publicado em: <small>" . $post->data . "</small><br><br>";
    echo "ID do autor: <small>" . $post->id_usuario . "</small><br><br>";
    
    // Cria o link "Ver mais" passando o ID do post para a página interna.php
    echo '<p class="text-muted"><strong><a href="interno.php?id=' . $post->id . '">Ver mais:</a></strong></p>';
}
?>


    </main>
    <footer>
        <a href="#">Termos de Compromisso</a> | <a href="https://www.instagram.com/">@Instagram</a><br/>
        Todos os direitos reservados @ 2024
    </footer>
</body>
</html>
