<?php
require_once('../model/Post.php');

$opcao = $_REQUEST['op'];

switch ($opcao) {
    case 'cadastrar':
        cadastrar();
        break;
    case 'editar':
        editar();
        break;
    case 'excluir':
        excluir();
        break;
        
        case 'ver':
        ver();
        break;
        case 'atualizar':
            atualizar();
            break;
}


function ver(){


//recepcionar o id do post, $_GET
//buscar o post no BD e armazenar o registro na variavel $post
//chamar a pagina interna com require_once();
$id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT); 

    $post = new post();

    $post = $post->buscarPorId($id);
  
    require_once('../../interno.php');

}

function cadastrar()
{
    // Validação de campos obrigatórios
    if (empty($_POST['titulo']) || empty($_POST['texto'])) {
        header('Location: ../../criar_post.php?erro=1');
        return false;
    }

    // Sanitização dos dados
    $titulo = filter_var($_POST['titulo'], FILTER_SANITIZE_STRING);
    $texto = filter_var($_POST['texto'], FILTER_SANITIZE_STRING);
    $id_usuario = $_POST['id_usuario'];  // Assumindo que o ID do usuário é passado pelo formulário

    if (empty($titulo) || empty($texto)) {
        header('Location: ../../criar_post.php?erro=1');
        return false;
    }

    // Criação do objeto Post e persistência dos dados
    $post = new Post();
    $post->setIdUsuario($id_usuario);
    $post->setTitulo($titulo);
    $post->setTexto($texto);
    $post->setData(date('Y-m-d H:i:s')); // Data atual

    if ($post->salvar()) {
        header('Location: ../../index.php?sucesso=1');
        return true;
    }
    header('Location: ../../index.php?erro=2');
    return false;
}

function editar()
{
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT); //ajuda a diminuir ataques de injecao de SQL
    //buscar no BD o personagem
    $post = new Post();
    $post = $post->selecionarPorId($id);
    //agora precisamos chamar o formulario de edicao de personagem  
    require_once('../../editar_post.php');
}
function atualizar()
{
    // Validação de campos obrigatórios
    if (empty($_POST['id']) || empty($_POST['titulo']) || empty($_POST['texto'])) {
        header('Location: ../../editar_post.php?erro=1');
        return false;
    }

    // Sanitização dos dados
    $id = $_POST['id'];
    $titulo = filter_var($_POST['titulo'], FILTER_SANITIZE_STRING);
    $texto = filter_var($_POST['texto'], FILTER_SANITIZE_STRING);

    if (empty($titulo) || empty($texto)) {
        header('Location: ../../editar_post.php?erro=1');
        return false;
    }

    // Criação do objeto Post e atualização dos dados
    $post = new Post();
    $post->setId($id);
    $post->setTitulo($titulo);
    $post->setTexto($texto);


    if ($post->atualizar()) {
        header('Location: ../../index.php?sucesso=2');
        return true;
    }
    header('Location: ../../index.php?erro=2');
    return false;
}

function excluir(){
    if(empty($_GET['id'])){
        header('Location: ../../lista-personagens.php?erro=1');
        return false;
    }
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $personagem = new Post();
    if ($personagem->excluir($id)) {
        header('Location: ../../lista-personagens.php?sucesso=2');
        return true; 
    } else {
        header('Location: ../../lista-personagens.php?erro=0');
        return false;
    }

}


// function excluir(){
//     if(empty($_GET['id'])){
//         header('Location: ../../lista-personagens.php?erro=1');
//         return false;
//     }
//     $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
//     $personagem = new Personagem();
//     if ($personagem->excluir($id)) {
//         header('Location: ../../lista-personagens.php?sucesso=2');
//         return true; 
//     } else {
//         header('Location: ../../lista-personagens.php?erro=0');
//         return false;
//     }

// }
?>
