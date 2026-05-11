<?php
$xml = simplexml_load_file("../club.xml");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Résultats des Concours</h1>
</header>

<nav>
    <a href="index.php">Accueil</a>
    <a href="inscription.php">Inscription</a>
    <a href="resultats.php">Résultats</a>
    <a href="requete.php">Requêtes</a>
</nav>

<div class="container">

<?php

foreach($xml->concours->concours as $c){

    echo "<h2>{$c->titre}</h2>";

    echo "
    <table>

        <tr>
            <th>Participant</th>
            <th>Complexité</th>
            <th>Temps</th>
            <th>Score</th>
        </tr>
    ";

    $max = 0;

    $scores = [];

    foreach($c->participants->participant as $p){

        $score =
        ((int)$p->complexite +
        (int)$p->tempsExecution)
        *
        (float)$c['coefficient'];

        $scores[] = $score;

        if($score > $max){
            $max = $score;
        }
    }

    $i = 0;

    foreach($c->participants->participant as $p){

        $membreNom = "";

        foreach($xml->membres->membre as $m){

            if((string)$m['id'] == (string)$p['membreRef']){

                $membreNom =
                $m->prenom . " " . $m->nom;
            }
        }

        $style = "";

        if($scores[$i] == $max){
            $style = "class='winner'";
        }

        echo "
        <tr $style>

            <td>$membreNom</td>

            <td>{$p->complexite}</td>

            <td>{$p->tempsExecution}</td>

            <td>{$scores[$i]}</td>

        </tr>
        ";

        $i++;
    }

    echo "</table>";
}
?>

</div>

</body>
</html>