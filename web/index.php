<?php
$xml = simplexml_load_file("../club.xml");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Club Info_Tech</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Club Info_Tech</h1>
</header>

<nav>
    <a href="index.php">Accueil</a>
    <a href="inscription.php">Inscription</a>
    <a href="resultats.php">Résultats</a>
    <a href="requete.php">Requêtes</a>
</nav>

<div class="container">

    <h2>Liste des Concours</h2>

    <table>

        <tr>
            <th>Titre</th>
            <th>Date</th>
            <th>Coefficient</th>
            <th>Catégorie</th>
        </tr>

        <?php
        foreach($xml->concours->concours as $c){

            $catId = (string)$c['categorieRef'];
            $libelle = "";

            foreach($xml->categories->categorie as $cat){
                if((string)$cat['id'] == $catId){
                    $libelle = (string)$cat['libelle'];
                }
            }

            echo "
            <tr>
                <td>{$c->titre}</td>
                <td>{$c['date']}</td>
                <td>{$c['coefficient']}</td>
                <td>$libelle</td>
            </tr>
            ";
        }
        ?>

    </table>

</div>

</body>
</html>