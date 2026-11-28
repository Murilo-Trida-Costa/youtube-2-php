<?php
require_once("./models/Video.php");

class VideoController{

    public static function Index(){    
        $videos = Video::all(); //Chama a função do all da classe video, por ser estatico, não se precisa instanciar o objeto
    
        //Inclui o home
        include_once("./views/home.php");
    }

    public static function create(){
        include_once("./views/form.php"); 
    }

    public static function store($request){
        $video = new Video(); //Instancia um novo objeto video

        //Adiciona os atributos paro o objeto video | Pegando as informações do form
        $video->title = $request['title'];
        $video->link = $request['link'];
        $video->description = $request['description'];

        //Aramzena o retorno do método save
        $response = $video->save(); //Chamando o método save

        $video = null; //Zera a variavel

        include_once("./views/form.php");
    }

    public static function delete($id){
        $response = Video::delete($id); //Chama o método delete e passa o parametro $id
    }

    public static function Edit($id){
        $video = Video::find($id)["data"][0]; //Executando o método find, e retornando apenas os data

        include_once("./views/form.php");   
    }

    public static function update($request){
        $video = new Video(); //Instancia um novo objeto video

        //Adiciona os atributos paro o objeto video | Pegando as informações do form
        $video->title = $_POST['title'];
        $video->link = $_POST['link'];
        $video->description = $_POST['description'];

        $id = $_POST["id"]; //Pegando os ID 

        //Aramzena o retorno do método save
        $response = $video->update($id); //Chamando o método save

        return header("Location: ".dirname($_SERVER['PHP_SELF'])); //Redireciona para index.php
    }

}//Fim do controler
?>