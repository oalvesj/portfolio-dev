<?php require __DIR__ . "/data.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $perfil["nome"] ?> | <?= $perfil["titulo"] ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">

        <!-- Apresentacao -->
        <section class="hero">
            <div class="hero__foto"><?= $perfil["iniciais"] ?></div>
            <p class="hero__saudacao">
                <?= $perfil["saudacao"] ?> <strong><?= $perfil["nome"] ?></strong> e sou
            </p>
            <h1 class="hero__titulo"><?= $perfil["titulo"] ?></h1>
            <p class="hero__sobre"><?= $perfil["sobre"] ?></p>

            <ul class="skills">
                <?php foreach ($skills as $skill): ?>
                    <li class="skill" style="--cor: <?= $skill["cor"] ?>">
                        <?= $skill["nome"] ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- Projetos -->
        <section class="projetos">
            <p class="secao__label">Meu trabalho</p>
            <h2 class="secao__titulo">Veja os projetos em destaque</h2>

            <div class="projetos__grid">
                <?php foreach ($projetos as $projeto): ?>
                    <article class="card">
                        <div class="card__thumb" style="--c1: <?= $projeto["c1"] ?>; --c2: <?= $projeto["c2"] ?>">
                            <?= $projeto["titulo"] ?>
                        </div>
                        <div class="card__body">
                            <h3 class="card__titulo"><?= $projeto["titulo"] ?></h3>
                            <p class="card__desc"><?= $projeto["descricao"] ?></p>
                            <ul class="card__tags">
                                <?php foreach ($projeto["tags"] as $tag): ?>
                                    <li class="tag"><?= $tag ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Contato -->
        <section class="contato">
            <p class="secao__label">Vamos conversar</p>
            <h2 class="secao__titulo">Entre em contato</h2>

            <div class="contato__grid">
                <?php foreach ($contatos as $contato): ?>
                    <a class="contato__item" href="<?= $contato["url"] ?>" target="_blank" rel="noopener">
                        <span class="contato__icone"><?= $contato["icone"] ?></span>
                        <span><?= $contato["nome"] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <footer class="rodape">
            <p>Feito por <?= $perfil["nome"] ?> &middot; Desafio Portfolio Dev - Rocketseat</p>
        </footer>

    </main>
</body>
</html>