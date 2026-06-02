<?php
require_once('Conexao.php');

class Post
{
    private $id;
    private $id_usuario;
    private $titulo;
    private $data;
    private $texto;
    private $banco;

    public function __construct()
    {
        $conexao = new Conexao();
        $this->banco = $conexao->getConexao();
    }

    // Getters e Setters
    public function getId()
    {
        return $this->id;
    }

    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function getData()
    {
        return $this->data;
    }

    public function getTexto()
    {
        return $this->texto;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }

    public function setData($data)
    {
        $this->data = $data;
    }

    public function setTexto($texto)
    {
        $this->texto = $texto;
    }

    // Método para salvar um novo post
    public function salvar()
    {
        $sql = 'INSERT INTO posts (id_usuario, titulo, data, texto) VALUES (:id_usuario, :titulo, :data, :texto)';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':id_usuario', $this->id_usuario, PDO::PARAM_INT);
        $consulta->bindValue(':titulo', $this->titulo, PDO::PARAM_STR);
        $consulta->bindValue(':data', $this->data, PDO::PARAM_STR); // Pode ser `DATETIME` no banco
        $consulta->bindValue(':texto', $this->texto, PDO::PARAM_STR);
        $resultado = $consulta->execute();
        
        return $resultado ? true : false;
    }

    // Método para buscar todos os posts de um usuário
    public function buscarTodos($id_usuario)
    {
        $sql = 'SELECT * FROM posts WHERE id_usuario = :id_usuario ORDER BY data DESC';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $consulta->execute(); 
         return $consulta->fetchAll(PDO::FETCH_CLASS, get_class());

        

    }

    public function selecionarPorId($id)
    {        
        $sql = 'SELECT * FROM posts WHERE id = :id';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        if ($consulta->execute() == false) return false;
        return $consulta->fetchObject('Post');
    }



    public function mostrar()
    {
        // Consulta para pegar todos os posts
        $sql = 'SELECT * FROM posts';
        $consulta = $this->banco->prepare($sql);
        
        // Executa a consulta
        $consulta->execute();
        
        // Retorna todos os posts como objetos
        return $consulta->fetchAll(PDO::FETCH_OBJ);
    }
    public function buscarPorId($id)
    {
        $sql = 'SELECT * FROM posts WHERE id = :id';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();
    
        // Verifique se a consulta retornou algum resultado
        $post = $consulta->fetchObject('Post');
    
     return $post;
    }
    

    // Método para atualizar um post
    public function atualizar()
    {
        $sql = 'UPDATE posts SET titulo = :titulo, texto = :texto WHERE id = :id';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':titulo', $this->titulo, PDO::PARAM_STR);
      
        $consulta->bindValue(':texto', $this->texto, PDO::PARAM_STR);
        $consulta->bindValue(':id', $this->id, PDO::PARAM_INT);
        
        $resultado = $consulta->execute();
        return $resultado ? true : false;
    }

    // Método para excluir um post
    public function excluir($id)
    {
        $sql = 'DELETE FROM posts WHERE id = :id';
        $consulta = $this->banco->prepare($sql);
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $resultado = $consulta->execute();
        if($resultado){
            return true;
        }else{
            return false;
        }
    }
}
