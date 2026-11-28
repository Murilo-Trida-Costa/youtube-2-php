    <div class="container">
        <div class="card mt-3 shadow">
            <div class="card-header bg-danger">
                <h1 class="h2 fw-bold text-white">🎥 <?=  isset($video) ? "Aletar" : "Novo"?> vídeo</h1>
            </div>
            <div class="card-body px-5 py-4">

                <!-- Feedback -->
                <?php
                //Se a variavel $resonse for definida, irá exibir a mensagem
                if(isset($response)){
                    echo '<div class="alert alert-'.$response["type"].' alert-dismissible fade show" role="alert">'.$response["msg"].'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                }
                ?>

                <!-- Formulario -->
                <form action="" method="POST">
                    
                    <!-- ID -->
                    <input type="hidden" name="id" value="<?=  $video['ID'] ?? null ?>">

                    <!-- Título -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Título</label>
                        <input name="title" type="text" class="form-control" id="title" value="<?=  $video['title'] ?? null ?>">
                    </div>

                    <!-- Link -->
                    <div class="mb-3">
                        <label for="link" class="form-label">Endereço do vídeo</label>
                        <input name="link" type="text" class="form-control" id="link" value="<?=  $video['link'] ?? null ?>">
                    </div>

                    <!-- Descrição -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Example textarea</label>
                        <textarea name="description" class="form-control" id="description" rows="3"><?=  $video['description'] ?? null ?></textarea>
                    </div>

                    <!-- Botões -->
                     <div class="d-flex gap-2 justify-content-end">
                        <button class="btn btn-secondary">Limpar</button>
                        <button class="btn btn-danger" type="submit">Salvar</button>
                     </div>
                </form>
            </div>
        </div>
    </div>