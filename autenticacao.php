<?php
require_once('../model/Usuario.php');
ini_set('session.cookie_httponly', 1); 
session_set_cookie_params(['samesite' => 'Strict']);
session_start();

$opcao = $_REQUEST['op'];

switch ($opcao) {
    case 'login':
        login();
        break;
    case 'logout':
        logout();
        break;
}


function login()
{
    //validacao de campos obrigatorios
    if (empty($_POST['email']) || empty($_POST['senha'])) {
        header('Location: ../../index.php?erro=1');
        return false;
    }

    //sanitizacao
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $senha = sha1($_POST['senha']);

    //verificacao do login
    $usuarios = new Usuario();
    $usuarioEncontrado = $usuarios->verificarCredenciais($email,$senha);
    if($usuarioEncontrado == false){
        header('location: ../../index.php?erro=2');
        return false;
    }

    //montagem de sessao
    $_SESSION['logado'] = true;
    $_SESSION['nome'] = $usuarioEncontrado->getNome();
    $_SESSION['id_usuario'] = $usuarioEncontrado->getId();
    
    if (session_status() != PHP_SESSION_ACTIVE) {
        session_regenerate_id(true); //exclui IDs antigos
        session_id(bin2hex(random_bytes(16))); //gera id aleatoria
    }
    header('Location: ../../lista-personagens.php');
    return true;

    

   
}


function logout()
{
    session_destroy();
    header('Location: ../../index.php?sucesso=0');
    return false;
}

