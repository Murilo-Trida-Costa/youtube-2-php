    <header class="text-center p-5 bg-danger text-white">
        <h1 class="fw-bold">You tube 2</h1>
        <h2 class="h4 px-5">Nosso site permite que você salve e organize seus vídeos favoritos em um só lugar, de forma simples e rápida. Assim, você nunca perde aquele conteúdo importante e acessa tudo quando quiser.</h2>
    </header>
    <div class="container px-3">
      <div class="row">
        
      <?php
      //Esse loop irá percorrer o array da função de retorna do all
      //Dentro da função, ele irá percorrer o array date com as informações
      foreach($videos["data"] as $kay => $videos){
        include("./views/card.php");
      } 
      ?>

      </div>
    </div>
