<?php


$xmlPath = '../club.xml';
$xml     = simplexml_load_file($xmlPath);

/* ---- Construire un tableau associatif catégorieId => libellé ---- */
$categories = [];
foreach ($xml->categories->categorie as $cat) {
    $categories[(string)$cat['id']] = (string)$cat['libelle'];
}

/* ---- Collecter les concours ---- */
$concours = [];
foreach ($xml->concours->concours as $c) {
    $catId      = (string)$c['categorieRef'];
    $nbPart     = count($c->participants->participant);
    $concours[] = [
        'id'          => (string)$c['id'],
        'titre'       => (string)$c->titre,
        'date'        => (string)$c['date'],
        'coefficient' => (float)$c['coefficient'],
        'categorie'   => $categories[$catId] ?? $catId,
        'nb'          => $nbPart,
    ];
}

/* ---- Trier par date ---- */
usort($concours, fn($a, $b) => strcmp($a['date'], $b['date']));

/* ---- Rendu ---- */
$pageTitle  = 'Liste des Concours';
$activePage = 'index';
$pageCSS    = 'index.css';

require 'layout.php';
?>

<main class="container">

    <h1 class="page-title">Liste des Concours</h1>

    <!-- Statistiques rapides -->
    <div class="stats-bar">
        <div class="stat-item">
            <span class="stat-number"><?= count($concours) ?></span>
            <span class="stat-label">Concours</span>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?= count($categories) ?></span>
            <span class="stat-label">Catégories</span>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?= array_sum(array_column($concours, 'nb')) ?></span>
            <span class="stat-label">Inscriptions</span>
        </div>
    </div>

    <!-- Tableau des concours -->
    <div class="table-wrap card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Date</th>
                        <th>Coeff.</th>
                        <th>Participants</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($concours as $i => $c): ?>
                    <tr class="row-animate" style="animation-delay:<?= $i * 60 ?>ms">
                        <td class="cell-id"><?= htmlspecialchars($c['id']) ?></td>
                        <td class="cell-titre"><?= htmlspecialchars($c['titre']) ?></td>
                        <td>
                            <span class="badge"><?= htmlspecialchars($c['categorie']) ?></span>
                        </td>
                        <td class="cell-date"><?= htmlspecialchars($c['date']) ?></td>
                        <td class="cell-coeff">×<?= number_format($c['coefficient'], 1) ?></td>
                        <td class="cell-nb">
                            <span class="pill"><?= $c['nb'] ?></span>
                        </td>
                        <td>
                            <a class="btn-sm" href="resultats.php?concours=<?= urlencode($c['id']) ?>">
                                Résultats →
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Cartes catégories -->
    <h2 class="section-title">Catégories</h2>
    <div class="cat-grid">
        <?php foreach ($categories as $id => $libelle): ?>
        <div class="cat-card card">
            <div class="cat-id"><?= htmlspecialchars($id) ?></div>
            <div class="cat-libelle"><?= htmlspecialchars($libelle) ?></div>
        </div>
        <?php endforeach; ?>
    </div>

</main>

</body>
</html>
