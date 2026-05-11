<?php

$xml = simplexml_load_file("../club.xml");

$message = "";

if(isset($_POST['submit'])){

    $concoursId = $_POST['concours'];
    $membreId = $_POST['membre'];

    foreach($xml->concours->concours as $concours){

        if((string)$concours['id'] == $concoursId){

            $participants = $concours->participants;

            $new = $participants->addChild("participant");

            $new->addAttribute("membreRef",$membreId);

            $new->addChild("complexite","0");
            $new->addChild("tempsExecution","0");

        }
    }

    $xml->asXML("../club.xml");

    $message = "Inscription réalisée avec succès !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Inscription Concours</h1>
</header>

<nav>
    <a href="index.php">Accueil</a>
    <a href="inscription.php">Inscription</a>
    <a href="resultats.php">Résultats</a>
    <a href="requete.php">Requêtes</a>
</nav>

<div class="container">

    <h2>Nouvelle inscription</h2>

    <form method="POST">

        <label>Membre :</label>

        <select name="membre">

            <?php
            foreach($xml->membres->membre as $m){

                echo "
                <option value='{$m['id']}'>
                    {$m->prenom} {$m->nom}
                </option>
                ";
            }
            ?>

        </select>

        <label>Concours :</label>

        <select name="concours">

            <?php
            foreach($xml->concours->concours as $c){

                echo "
                <option value='{$c['id']}'>
                    {$c->titre}
                </option>
                ";
            }
            ?>

        </select>

        <button type="submit" name="submit">
            Inscrire
        </button>

    </form>

    <p><?= $message ?></p>

</div>

</body>
</html>