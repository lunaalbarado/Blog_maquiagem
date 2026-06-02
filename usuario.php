<?php
require_once('../model/Usuario.php');

$opcao = $_REQUEST['op'];

switch ($opcao) {
    case 'cadastrar':
        cadastrar();
        break;
}

function cadastrar()
{
   
    //validacao de campos obrigatorios
    if (empty($_POST['email']) || empty($_POST['senha'])) {
        header('Location: ../../cadastrar.php?erro=1');
        return false;
    }
    //sanitizacao
    $nome = filter_var($_POST['nome'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $senha = sha1($_POST['senha']);
    echo $senha;
    
    if (empty($nome)) $nome = '';

    //persistencia de dados
    $usuario = new Usuario();
    $usuario->setNome($nome);
    $usuario->setEmail($email);
    $usuario->setSenha($senha);
    if ($usuario->salvar()) {
        header('Location: ../../index.php?sucesso=3');
        return true;
    }
    header('Location: ../../index.php?erro=2');
    return false;
}










