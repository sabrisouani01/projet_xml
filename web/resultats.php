<?php
/**
 * resultats.php — Page 3 : Résultats des concours
 *
 * - Liste déroulante pour sélectionner un concours (GET ?concours=COx)
 * - Tableau des participants avec score calculé : (complexite + tempsExecution) × coefficient
 * - Mise en évidence du/des vainqueur(s) (score maximum)
 * - Gestion des ex-aequo
 */

$xmlPath = '../club.xml';
$xml     = simplexml_load_file($xmlPath);

/* ---- Catégories ---- */
$categories = [];
foreach ($xml->categories->categorie as $cat) {
    $categories[(string)$cat['id']] = (string)$cat['libelle'];
}

/* ---- Membres ---- */
$membres = [];
foreach ($xml->membres->membre as $m) {
    $membres[(string)$m['id']] = [
        'prenom' => (string)$m->prenom,
        'nom'    => (string)$m->nom,
        'catRef' => (string)$m['categorieRef'],
    ];
}

/* ---- Concours ---- */
$concoursList = [];
foreach ($xml->concours->concours as $c) {
    $concoursList[(string)$c['id']] = [
        'id'          => (string)$c['id'],
        'titre'       => (string)$c->titre,
        'date'        => (string)$c['date'],
        'coefficient' => (float)$c['coefficient'],
        'catRef'      => (string)$c['categorieRef'],
        'node'        => $c,
    ];
}

/* ---- Concours sélectionné ---- */
$selectedId = $_GET['concours'] ?? array_key_first($concoursList);
if (!isset($concoursList[$selectedId])) {
    $selectedId = array_key_first($concoursList);
}

/* ---- Calcul des scores pour le concours sélectionné ---- */
$resultats  = [];
$coeff      = $concoursList[$selectedId]['coefficient'];
$concoursNode = $concoursList[$selectedId]['node'];

foreach ($concoursNode->participants->participant as $p) {
    $ref   = (string)$p['membreRef'];
    $score = ((int)$p->complexite + (int)$p->tempsExecution) * $coeff;

    $resultats[] = [
        'ref'            => $ref,
        'nomComplet'     => isset($membres[$ref])
                            ? $membres[$ref]['prenom'] . ' ' . $membres[$ref]['nom']
                            : $ref,
        'complexite'     => (int)$p->complexite,
        'tempsExecution' => (int)$p->tempsExecution,
        'score'          => $score,
    ];
}

/* Trier par score décroissant */
usort($resultats, fn($a, $b) => $b['score'] <=> $a['score']);

$maxScore = !empty($resultats) ? $resultats[0]['score'] : 0;

/* ---- Rendu ---- */
$pageTitle  = 'Résultats';
$activePage = 'resultats';
$pageCSS    = 'resultats.css';

require 'layout.php';
?>

<main class="container">

    <h1 class="page-title">Résultats des Concours</h1>

    <!-- Sélecteur de concours -->
    <div class="concours-selector card">
        <form method="GET" id="selectorForm">
            <label for="concours" class="sel-label">Sélectionner un concours</label>
            <div class="sel-row">
                <select name="concours" id="concours" onchange="this.form.submit()">
                    <?php foreach ($concoursList as $id => $co): ?>
                    <option value="<?= htmlspecialchars($id) ?>"
                            <?= $id === $selectedId ? 'selected' : '' ?>>
                        <?= htmlspecialchars($co['titre']) ?>
                        — <?= htmlspecialchars($categories[$co['catRef']] ?? $co['catRef']) ?>
                        (<?= htmlspecialchars($co['date']) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

        <!-- Méta du concours sélectionné -->
        <div class="concours-meta">
            <?php $cur = $concoursList[$selectedId]; ?>
            <div class="meta-chip">
                <span class="meta-key">Catégorie</span>
                <span class="meta-val"><?= htmlspecialchars($categories[$cur['catRef']] ?? '') ?></span>
            </div>
            <div class="meta-chip">
                <span class="meta-key">Date</span>
                <span class="meta-val"><?= htmlspecialchars($cur['date']) ?></span>
            </div>
            <div class="meta-chip">
                <span class="meta-key">Coefficient</span>
                <span class="meta-val coeff-val">×<?= number_format($cur['coefficient'], 1) ?></span>
            </div>
            <div class="meta-chip">
                <span class="meta-key">Participants</span>
                <span class="meta-val"><?= count($resultats) ?></span>
            </div>
        </div>
    </div>

    <?php if (empty($resultats)): ?>
    <div class="empty-state card">
        <p>Aucun participant inscrit à ce concours.</p>
        <a href="inscription.php" class="link-accent">Inscrire un membre →</a>
    </div>

    <?php else: ?>

    <!-- Podium (top 3) -->
    <?php if (count($resultats) >= 1): ?>
    <div class="podium-section">
        <h2 class="section-label">Classement</h2>
        <div class="podium">
            <?php
            $medals = ['🥇', '🥈', '🥉'];
            $top    = array_slice($resultats, 0, min(3, count($resultats)));
            /* Réordonner pour affichage visuel : 2e - 1er - 3e */
            $display = [];
            if (count($top) >= 2) $display[] = $top[1];
            $display[] = $top[0];
            if (count($top) >= 3) $display[] = $top[2];

            foreach ($display as $item):
                $rank = array_search($item, $top);
                $isWinner = ($item['score'] === $maxScore);
            ?>
            <div class="podium-card <?= $rank === 0 ? 'podium-first' : '' ?>">
                <div class="podium-medal"><?= $medals[$rank] ?></div>
                <div class="podium-name"><?= htmlspecialchars($item['nomComplet']) ?></div>
                <div class="podium-score"><?= number_format($item['score'], 2) ?></div>
                <?php if ($isWinner && $rank === 0): ?>
                <div class="podium-crown">Vainqueur</div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tableau complet -->
    <div class="table-wrap card">
        <div class="table-header">
            <h2 class="section-label">Tableau complet</h2>
            <span class="formula-note">Score = (Complexité + Temps) × Coefficient</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Rang</th>
                        <th>Participant</th>
                        <th>Complexité</th>
                        <th>Temps (ms)</th>
                        <th>Score</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultats as $rang => $r): ?>
                    <?php $winner = ($r['score'] === $maxScore); ?>
                    <tr class="<?= $winner ? 'row-winner' : '' ?> row-animate"
                        style="animation-delay:<?= $rang * 60 ?>ms">
                        <td class="cell-rang">
                            <?php
                            echo match($rang) {
                                0 => '<span class="medal">🥇</span>',
                                1 => '<span class="medal">🥈</span>',
                                2 => '<span class="medal">🥉</span>',
                                default => '<span class="rank-num">' . ($rang + 1) . '</span>',
                            };
                            ?>
                        </td>
                        <td class="cell-name"><?= htmlspecialchars($r['nomComplet']) ?></td>
                        <td class="cell-num"><?= $r['complexite'] ?></td>
                        <td class="cell-num"><?= $r['tempsExecution'] ?></td>
                        <td class="cell-score <?= $winner ? 'score-max' : '' ?>">
                            <?= number_format($r['score'], 2) ?>
                        </td>
                        <td>
                            <?php if ($winner): ?>
                            <span class="badge-winner">★ Vainqueur</span>
                            <?php else: ?>
                            <span class="badge-participant">Participant</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php endif; ?>

</main>

</body>
</html>
