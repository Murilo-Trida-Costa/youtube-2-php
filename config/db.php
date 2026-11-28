<?php
class Database{

    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db = "aula_crud";
    private $conn;

    public function __construct(){
        try{
            //Realizando a conexão com BD
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->db}", $this->user, $this->pass);

            //Define para lançar a exeções em caso de erro
            $this->conn ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch (\PDOException $e){
            die("Erro de banco de dados" . $e->getMessage());
        }
    }//fim do construtor

    public function getConnection(){
        return $this->conn;
    }

}//fim da classe