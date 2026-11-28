<?php 
//Importando a classe de conexão
require_once('./config/db.php');

class Video{
    //Atributos
    private  int $ID;
    public string $title;
    public string $link;
    public string $description;

    //métodos(funções)
    public function save(){
        //Criando uma instancia da classe de conexão com o Bando de dados
        $db = new Database();

        try{
            //Criando o comando SQL
            $sql = "INSERT INTO videos (title, description, link) VALUES (:title, :description, :link)";

            //Preparando o comando 
            $stmt = $db->getConnection()->prepare($sql);
            $stmt->bindParam(":title", $this->title);
            $stmt->bindParam(":link", $this->link);
            $stmt->bindParam(":description", $this->description);

            //Executa o comando SQL
            $stmt->execute();

            return [
                "type" => "success",
                "msg"=> "Vídeo cadastrado com sucesso!"
            ];

        }catch(PDOException $e){
            return [
                "type" => "danger",
                "msg"=> "Erro ao cadastrar o vídeo",
                "datail" => $e->getMessage()
            ];
        }
    }//fim do save

    public static function all(){
        //Criando uma instancia da classe de conexão com o Bando de dados
        $db = new Database();

        try{
            //Criando o comando SQL
            $sql = "SELECT * FROM videos";

            //Preparando o comando 
            $stmt = $db->getConnection()->prepare($sql);

            //Executa o comando SQL
            $stmt->execute();

            //Armazena os dados objetido pelo $stmt, e orgamiza em forma de vetor nomeado
            $video = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                "type" => "success",
                "msg"=> "Vídeo carregado com sucesso!",
                "data" => $video
            ];

        }catch(PDOException $e){
            return [
                "type" => "danger",
                "msg"=> "Erro ao cadastrar o vídeo",
                "datail" => $e->getMessage()
            ];
        }
    }//fim do all

    public static function delete($id){
        //Criando uma instancia da classe de conexão com o Bando de dados
        $db = new Database();

        try{
            //Criando o comando SQL
            $sql = "DELETE FROM videos WHERE ID = :id";

            //Preparando o comando 
            $stmt = $db->getConnection()->prepare($sql);
            $stmt->bindParam(":id", $id);

            //Executa o comando SQL
            $stmt->execute();

            return [
                "type" => "success",
                "msg"=> "Vídeo excluido com sucesso!"
            ];

        }catch(PDOException $e){
            return [
                "type" => "danger",
                "msg"=> "Erro ao cadastrar o vídeo",
                "datail" => $e->getMessage()
            ];
        }
    }//fim do delete

    public static function find($id){ //Pega as informações no BD e retorna um array com as informações do video
        //Criando uma instancia da classe de conexão com o Bando de dados
        $db = new Database();

        try{
            //Criando o comando SQL
            $sql = "SELECT * FROM videos WHERE ID = :id LIMIT 1";

            //Preparando o comando 
            $stmt = $db->getConnection()->prepare($sql);
            $stmt->bindParam(":id", $id);

            //Executa o comando SQL
            $stmt->execute();

            //Armazena os dados objetido pelo $stmt, e orgamiza em forma de vetor nomeado
            $video = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                "type" => "success",
                "msg"=> "Vídeo Encontrado com sucesso!",
                "data" => $video
            ];

        }catch(PDOException $e){
            return [
                "type" => "danger",
                "msg"=> "Erro ao Selecionar o vídeo",
                "datail" => $e->getMessage()
            ];
        }
    }//fim do find

    public function update($id){
        //Criando uma instancia da classe de conexão com o Bando de dados
        $db = new Database();

        try{
            //Criando o comando SQL
            $sql = "UPDATE videos SET title = :title, description = :description, link = :link WHERE ID = :id;";

             //Preparando o comando 
            $stmt = $db->getConnection()->prepare($sql);
            $stmt->bindParam(":title", $this->title);
            $stmt->bindParam(":link", $this->link);
            $stmt->bindParam(":description", $this->description);
            $stmt->bindParam(":id", $id);

            //Executa o comando SQL
            $stmt->execute();

            return [
                "type" => "success",
                "msg"=> "Vídeo alterado com sucesso!"
            ];

        }catch(PDOException $e){
            return [
                "type" => "danger",
                "msg"=> "Erro ao atualizar o vídeo",
                "datail" => $e->getMessage()
            ];
        }
    }//fim do update

}//fim da classe
?>