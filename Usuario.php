<?php
require_once('Conexao.php');

class Usuario
{
    private $id;
    private $nome;
    private $email;
    private $senha;
    private $banco;

    public function __construct()
    {
        // Cria a conexão com o banco de dados
        $conexao = new Conexao();
        $this->banco = $conexao->getConexao();
    }

    // Getters
    public function getId()
    {
        return $this->id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getSenha()
    {
        return $this->senha;
    }
    public function setId($id)
    {
        $this->id = $id;
    }


    // Setters
    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setSenha($senha)
    {
        // Armazena a senha de maneira segura
      //  $this->senha = password_hash($senha, PASSWORD_DEFAULT);
      $this->senha = $senha;
    }

    
    public function verificarCredenciais($email, $senha)
    {
        $sql = 'SELECT * FROM usuario WHERE email = :email AND senha = :senha';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':email', $email, PDO::PARAM_STR);
        $consulta->bindValue(':senha', $senha, PDO::PARAM_STR);
        if ($consulta->execute() == false) return false;
        return $consulta->fetchObject('Usuario');
    }

    // Método para salvar um novo usuário no banco de dados
    public function salvar()
    {
        $sql = 'INSERT INTO usuario (nome, email, senha) VALUES (:nome, :email, :senha)';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':nome', $this->nome, PDO::PARAM_STR);
        $consulta->bindValue(':email', $this->email, PDO::PARAM_STR);
        $consulta->bindValue(':senha', $this->senha, PDO::PARAM_STR);
        
        return $consulta->execute();
    }

    // Método para buscar um usuário por ID
    public function buscarPorId($id)
    {
        $sql = 'SELECT * FROM usuario WHERE id = :id';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();
        
        return $consulta->fetchObject('Usuario'); // Retorna o objeto Usuario
    }

    // Método para buscar todos os usuários
    public function buscarTodos()
    {
        $sql = 'SELECT * FROM usuario';
        $consulta = $this->banco->prepare($sql);
        
        $consulta->execute();
        
        return $consulta->fetchAll(PDO::FETCH_OBJ); // Retorna todos os usuários
    }

    // Método para atualizar os dados do usuário
    public function atualizar()
    {
        $sql = 'UPDATE usuario SET nome = :nome, email = :email, senha = :senha WHERE id = :id';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':nome', $this->nome, PDO::PARAM_STR);
        $consulta->bindValue(':email', $this->email, PDO::PARAM_STR);
        $consulta->bindValue(':senha', $this->senha, PDO::PARAM_STR);
        $consulta->bindValue(':id', $this->id, PDO::PARAM_INT);
        
        return $consulta->execute();
    }

    // Método para excluir um usuário
    public function excluir()
    {
        $sql = 'DELETE FROM usuario WHERE id = :id';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':id', $this->id, PDO::PARAM_INT);
        
        return $consulta->execute();
    }
}
?>
