
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ma bibliothèque</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="bibliotheque">

        <div class="header">
            <div class="logo">📖</div>

            <div>
                <h1>Ma bibliothèque</h1>
                <p>Liste des livres publiés après 2010</p>
            </div>
        </div>

        <div class="livres">

            <?php foreach ($getData as $livre): ?>

                <?php if ($livre["annee"] > 2010): ?>

                    <div class="livre">

                        <div class="info">

                            <div class="icone">📘</div>

                            <div class="details">
                                <h3><?= $livre["titre"] ?></h3>

                                <p>
                                    <?= $livre["auteur"] ?>
                                    •
                                    <?= $livre["categorie"] ?>
                                </p>
                            </div>

                        </div>

                        <?php if ($livre["disponible"]): ?>

                            <span class="statut disponible">
                                🟢 Disponible
                            </span>

                        <?php else: ?>

                            <span class="statut emprunte">
                                🟠 Emprunté
                            </span>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

    </div>

</body>
</html>
