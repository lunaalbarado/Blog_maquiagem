<?php

class Conexao
{
    private $driver = 'mysql';
    private $port = 3306;
    private $host = 'localhost';
    private $database = 'blog';
    private $user = 'root';
    private $password = '';


    public function getConexao()
    {
        $conexao = null; //depois a ideia eh ter o objeto PDO
        try {
            //'mysql:host=localhost;port=3306;dbname=phpheroisdb'
            $conexao = new PDO(
                "$this->driver:host=$this->host;port=$this->port;dbname=$this->database",
                $this->user,
                $this->password
            );
            $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //seta config para exibir os erros em pagina
        } catch (PDOException $erro) {
            echo 'Problemas no BD, volte mais tarde<br>';
            //require_once('pagina_manutencao.php');
            echo $erro->getMessage();
        }
        return $conexao;
    }
}
