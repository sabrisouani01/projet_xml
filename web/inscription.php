<?php
/**
 * inscription.php — Page 2 : Inscription d'un membre à un concours
 *
 * - Sélection du concours et du membre
 * - Saisie de la complexité (0-100) et du temps d'exécution (ms)
 * - Persistance dans club.xml via SimpleXML::asXML()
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
    $membres[] = [
        'id'     => (string)$m['id'],
        'prenom' => (string)$m->prenom,
        'nom'    => (string)$m->nom,
        'catRef' => (string)$m['categorieRef'],
    ];
}

/* ---- Concours ---- */
$concoursList = [];
foreach ($xml->concours->concours as $c) {
    $concoursList[] = [
        'id'     => (string)$c['id'],
        'titre'  => (string)$c->titre,
        'catRef' => (string)$c['categorieRef'],
        'coeff'  => (float)$c['coefficient'],
    ];
}

/* ---- Traitement du formulaire ---- */
$message     = '';
$messageType = '';

if (isset($_POST['submit'])) {
    $concoursId = trim($_POST['concours']       ?? '');
    $membreId   = trim($_POST['membre']          ?? '');
    $complexite = (int)($_POST['complexite']     ?? 0);
    $tempsExec  = (int)($_POST['tempsExecution'] ?? 0);

    /* Validation */
    $concoursOk = null;
    foreach ($concoursList as $co) {
        if ($co['id'] === $concoursId) { $concoursOk = $co; break; }
    }

    $membreOk = null;
    foreach ($membres as $mb) {
        if ($mb['id'] === $membreId) { $membreOk = $mb; break; }
    }

    if (!$concoursOk || !$membreOk) {
        $message     = 'Sélection invalide. Veuillez réessayer.';
        $messageType = 'error';

    } elseif ($complexite < 0 || $complexite > 100) {
        $message     = 'La complexité doit être comprise entre 0 et 100.';
        $messageType = 'error';

    } elseif ($tempsExec < 0) {
        $message     = "Le temps d'exécution doit être positif.";
        $messageType = 'error';

    } else {
        /* Insertion dans le XML */
        foreach ($xml->concours->concours as $c) {
            if ((string)$c['id'] === $concoursId) {
                $part = $c->participants->addChild('participant');
                $part->addAttribute('membreRef', $membreId);
                $part->addChild('complexite',    (string)$complexite);
                $part->addChild('tempsExecution',(string)$tempsExec);
                break;
            }
        }

        $xml->asXML($xmlPath);

        $score       = ($complexite + $tempsExec) * $concoursOk['coeff'];
        $nomComplet  = $membreOk['prenom'] . ' ' . $membreOk['nom'];
        $message     = "✓ {$nomComplet} inscrit(e) avec succès ! Score calculé : " . number_format($score, 2);
        $messageType = 'success';

        /* Recharger le XML pour afficher l'état à jour */
        $xml = simplexml_load_file($xmlPath);
    }
}

/* ---- Rendu ---- */
$pageTitle  = 'Inscription';
$activePage = 'inscription';
$pageCSS    = 'inscription.css';

require 'layout.php';
?>

<main class="container">

    <h1 class="page-title">Nouvelle Inscription</h1>

    <?php if ($message): ?>
    <div class="alert alert--<?= $messageType ?>">
        <?= htmlspecialchars($message) ?>
    </div>
    <?php endif; ?>

    <!-- Formulaire -->
    <div class="card form-card">

        <form method="POST" id="inscForm">

            <!-- Concours -->
            <div class="field">
                <label for="concours">Concours</label>
                <select name="concours" id="concours" required>
                    <option value="" disabled selected>— Sélectionnez... —</option>
                    <?php foreach ($concoursList as $co): ?>
                    <option value="<?= htmlspecialchars($co['id']) ?>"
                            <?= (($_POST['concours'] ?? '') === $co['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($co['titre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Membre -->
            <div class="field">
                <label for="membre">Membre</label>
                <select name="membre" id="membre" required>
                    <option value="" disabled selected>— Sélectionnez... —</option>
                    <?php foreach ($membres as $mb): ?>
                    <option value="<?= htmlspecialchars($mb['id']) ?>"
                            <?= (($_POST['membre'] ?? '') === $mb['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mb['prenom'] . ' ' . $mb['nom']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Complexité + Temps -->
            <div class="field-row">
                <div class="field">
                    <label for="complexite">Complexité de l'algo (0-100)</label>
                    <input type="number"
                           name="complexite"
                           id="complexite"
                           min="0" max="100"
                           value="<?= htmlspecialchars((string)($_POST['complexite'] ?? '')) ?>"
                           placeholder="ex. 85"
                           required>
                </div>
                <div class="field">
                    <label for="tempsExecution">Temps d'exécution (ms)</label>
                    <input type="number"
                           name="tempsExecution"
                           id="tempsExecution"
                           min="0"
                           value="<?= htmlspecialchars((string)($_POST['tempsExecution'] ?? '')) ?>"
                           placeholder="ex. 120"
                           required>
                </div>
            </div>

            <button type="submit" name="submit" class="btn-primary">
                S'inscrire →
            </button>

        </form>

    </div>

    <!-- Récapitulatif par concours -->
    <h2 class="section-title" style="margin-top:48px;">Participants actuels</h2>

    <?php foreach ($xml->concours->concours as $c): ?>
    <?php
    $coeff        = (float)$c['coefficient'];
    $participants = [];
    foreach ($c->participants->participant as $p) {
        $ref   = (string)$p['membreRef'];
        $score = ((int)$p->complexite + (int)$p->tempsExecution) * $coeff;
        $nom   = $ref;
        foreach ($membres as $mb) {
            if ($mb['id'] === $ref) { $nom = $mb['prenom'] . ' ' . $mb['nom']; break; }
        }
        $participants[] = [
            'nom'   => $nom,
            'compl' => (int)$p->complexite,
            'temps' => (int)$p->tempsExecution,
            'score' => $score,
        ];
    }
    $maxScore = !empty($participants) ? max(array_column($participants, 'score')) : 0;
    ?>

    <div class="recap-block card">
        <div class="recap-titre">
            <?= htmlspecialchars((string)$c->titre) ?>
            <span class="recap-cat"><?= htmlspecialchars($categories[(string)$c['categorieRef']] ?? '') ?></span>
            <span class="recap-coeff">×<?= number_format($coeff, 1) ?></span>
        </div>

        <?php if (empty($participants)): ?>
        <p class="recap-empty">Aucun participant.</p>
        <?php else: ?>
        <div class="table-scroll">
            <table class="recap-table">
                <thead>
                    <tr>
                        <th>Membre</th>
                        <th>Complexité</th>
                        <th>Temps (ms)</th>
                        <th>Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participants as $p): ?>
                    <tr <?= $p['score'] === $maxScore ? 'class="row-winner"' : '' ?>>
                        <td><?= htmlspecialchars($p['nom']) ?></td>
                        <td><?= $p['compl'] ?></td>
                        <td><?= $p['temps'] ?></td>
                        <td class="<?= $p['score'] === $maxScore ? 'score-max' : '' ?>">
                            <?= number_format($p['score'], 2) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <?php endforeach; ?>

</main>

</body>
</html>