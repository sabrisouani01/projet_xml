<?php
/**
 * layout.php — En-tête et navigation partagés
 * Inclure en haut de chaque page avec :
 *   $pageTitle  = "Titre de la page"
 *   $activePage = "index" | "inscription" | "resultats" | "requete"
 * puis : require 'layout.php';
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Club Info_Tech') ?> — Club Info_Tech</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">

    <!-- CSS commun -->
    <link rel="stylesheet" href="shared.css">

    <!-- CSS propre à la page courante -->
    <?php if (!empty($pageCSS)): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($pageCSS) ?>">
    <?php endif; ?>
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div class="logo">
            <span class="logo-icon">&#9670;</span>
            <span class="logo-text">Info<em>Tech</em></span>
        </div>
        <button class="nav-toggle" id="navToggle" aria-label="Menu">&#9776;</button>
    </div>
</header>

<nav class="site-nav" id="siteNav">
    <ul>
        <li><a href="index.php"      <?= ($activePage ?? '') === 'index'       ? 'class="active"' : '' ?>>&#9670; Concours</a></li>
        <li><a href="inscription.php" <?= ($activePage ?? '') === 'inscription'  ? 'class="active"' : '' ?>>&#43; Inscription</a></li>
        <li><a href="resultats.php"  <?= ($activePage ?? '') === 'resultats'   ? 'class="active"' : '' ?>>&#8801; Résultats</a></li>
        <li><a href="requete.php"    <?= ($activePage ?? '') === 'requete'     ? 'class="active"' : '' ?>>&#10095; Requêtes</a></li>
    </ul>
</nav>

<script>
document.getElementById('navToggle').addEventListener('click', function () {
    document.getElementById('siteNav').classList.toggle('open');
});
</script>
