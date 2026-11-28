<div class="col-3 mt-2">
    <!-- Inicio do card -->
        <div class="card shadow p-2">
            <div class="card-hedar d-flex justify-content-between align-items-center">
                <span class="fw-bold"><?= $videos["title"] ?></span>
                <span class="d-flex gap-1">
                    <a href="videos/edit/<?= $videos["ID"] ?>" type="button" class="btn btn-outline-secondary btn-sm">✏️</a>
                    <form action="videos/delete/<?= $videos["ID"] ?>" method="post">
                        <input type="hidden" name="ID" value="<?= $videos["ID"] ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm">❌</button>
                    </form>
                </span>
            </div>
            <div class="card-body">
            <?php
            //Realiza uma opreração na string
            parse_str(parse_url($videos["link"], PHP_URL_QUERY), $params);
            $IdVideoYoutube = $params["v"];
            ?>
              <iframe width="100%" height="200" src="https://www.youtube.com/embed/<?= $IdVideoYoutube ?>?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
              <p class="card-text"><?= $videos["description"] ?></p>
              <a target="_blank" href="<?= $videos['link'] ?>" class="btn btn-danger w-100">Ver oliginal</a>
            </div>
        </div> <!-- Fim do card -->
</div> <!-- Fim do col -->  