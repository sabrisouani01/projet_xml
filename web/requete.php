<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Requêtes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Requêtes libres</h1>
</header>

<nav>
    <a href="index.php">Accueil</a>
    <a href="inscription.php">Inscription</a>
    <a href="resultats.php">Résultats</a>
    <a href="requete.php">Requêtes</a>
</nav>

<div class="container">

    <h2>Zone de requête</h2>

    <form method="POST">

        <textarea name="requete"
                  rows="10"
                  cols="80"></textarea>

        <button type="submit">
            Exécuter
        </button>

    </form>

    <?php

    if(isset($_POST['requete'])){

        echo "<h3>Résultat :</h3>";

        echo "<pre>";
        echo htmlspecialchars($_POST['requete']);
        echo "</pre>";
    }

    ?>

</div>

</body>
</html>