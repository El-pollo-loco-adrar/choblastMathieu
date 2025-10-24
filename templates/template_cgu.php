<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <title><?= $title ?? '' ?></title>
</head>

<body>
    <main class="container">
        <?php include "components/components_navbar.php" ?>

        <h1>Bienvenue sur les CGU</h1>
        <p style="color: red; text-align:center">Lis la doc !</p>

        <div class="gif-wrapper">
            <div
                class="tenor-gif-embed"
                data-postid="16534297"
                data-share-method="host"
                data-aspect-ratio="1.4"
                data-width="500px">
                <a href="https://tenor.com/view/patrick-sebastien-tourner-les-serviettes-tournez-fete-party-gif-16534297">
                    Patrick Sebastien Tourner Les Serviettes GIF
                </a>
                from
                <a href="https://tenor.com/search/patrick+sebastien-gifs">
                    Patrick Sebastien GIFs
                </a>
            </div>
            <script type="text/javascript" async src="https://tenor.com/embed.js"></script>
        </div>

        <style>
            .gif-wrapper {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 50vh;
                /* tu peux ajuster ici selon le rendu */
            }
        </style>
    </main>

    <?php include "components/components_footer.php" ?>
</body>

</html>