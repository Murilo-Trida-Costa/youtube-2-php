<?php
/* =========================================================
GET     /                        Lista todos os vídeos
GET     /videos/create           Formulário de criação
POST    /videos/create           Salva novo video
GET     /videos/edit/{id}        Formulário de edição
POST    /videos/uptate/{id}      Atualiza vídeo
POST    /videos/delete/{id}      Delete vídeo
========================================================== */

//1. Captura a URL completa (URI) e o Método HTTP
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

//Obtém o caminho base
$base_path = str_replace(basename($_SERVER['SCRIPT_NAME']), '' , $_SERVER['SCRIPT_NAME']); //Realiza a subtração de string

//Remova o caminho base da URI atual para obter apenas a rota limpa (ex: /videos/create)
$route = str_replace($base_path, '' , $_SERVER['REQUEST_URI']);

//Remove a query string, se houver
$route = strtok($route, '?'); //Ignora os caracters que estão apertir do sinal indocado

//Divide a rota em parttes
$routeParts = array_values(array_filter(explode('/', $route)));

//Inicializa os valores
$recurso = $routeParts[0] ?? null;
$acao = $routeParts[1] ?? null;
$parametro = $routeParts[2] ?? null;

/* =========================================================
                        ROTAS
========================================================== */
require_once("./controllers/VideoContoller.php");


if($method === "GET" && $recurso === null){
    //Chamada da função index
    VideoController::Index();
}

//GET     /videos/create 
if($method === "GET" && $recurso === "videos" && $acao == "create"){
    VideoController::create();   
}

//POST    /videos/create - Rota para receber os dados
if($method === "POST" && $recurso === "videos" && $acao == "create"){
    VideoController::store($_REQUEST);
}

//POST    /videos/delete/{id}      Delete vídeo
if($method === "POST" && $recurso === "videos" && $acao == "delete" && isset($parametro)){
    VideoController::delete($_REQUEST["ID"]);

    header("Location: $base_path"); //Redireciona para index.php
    //Quando o header redireciona, entre na rota do select, mostrando que o video foi excluido
}

//GET     /videos/edit/{id}        Formulário de edição
if($method === "GET" && $recurso === "videos" && $acao == "edit" && isset($parametro)){ 
    VideoController::Edit($parametro);
}

//POST    /videos/uptate/{id}      Atualiza vídeo
if($method === "POST" && $recurso === "videos" && $acao == "edit" && isset($parametro)){
    VideoController::update($_REQUEST);
}
?>