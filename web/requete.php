<?php


$xmlPath = '../club.xml';
$xml     = simplexml_load_file($xmlPath);

/* ---- Helpers ---- */
$categories = [];
foreach ($xml->categories->categorie as $cat) {
    $categories[(string)$cat['id']] = (string)$cat['libelle'];
}

$membres = [];
foreach ($xml->membres->membre as $m) {
    $membres[(string)$m['id']] = [
        'id'     => (string)$m['id'],
        'prenom' => (string)$m->prenom,
        'nom'    => (string)$m->nom,
        'catRef' => (string)$m['categorieRef'],
    ];
}


function runQ1(SimpleXMLElement $xml, array $categories): string {
    $lines = ["<membres>"];
    foreach ($xml->membres->membre as $m) {
        $id  = htmlspecialchars((string)$m['id']);
        $nom = htmlspecialchars((string)$m->prenom . ' ' . (string)$m->nom);
        $em  = htmlspecialchars((string)$m->email);
        $cat = htmlspecialchars($categories[(string)$m['categorieRef']] ?? '');
        $lines[] = "  <membre id=\"$id\">";
        $lines[] = "    <nomComplet>$nom</nomComplet>";
        $lines[] = "    <email>$em</email>";
        $lines[] = "    <categorie>$cat</categorie>";
        $lines[] = "  </membre>";
    }
    $lines[] = "</membres>";
    return implode("\n", $lines);
}

function runQ2(SimpleXMLElement $xml, array $categories): string {
    $rows = [];
    foreach ($xml->concours->concours as $c) {
        $rows[] = [
            'titre'  => (string)$c->titre,
            'date'   => (string)$c['date'],
            'coeff'  => (string)$c['coefficient'],
            'catRef' => (string)$c['categorieRef'],
        ];
    }
    usort($rows, fn($a, $b) => strcmp($a['date'], $b['date']));
    $lines = ["<concours>"];
    foreach ($rows as $r) {
        $lines[] = "  <concours>";
        $lines[] = "    <titre>" . htmlspecialchars($r['titre']) . "</titre>";
        $lines[] = "    <date>" . htmlspecialchars($r['date']) . "</date>";
        $lines[] = "    <coefficient>" . htmlspecialchars($r['coeff']) . "</coefficient>";
        $lines[] = "    <categorie>" . htmlspecialchars($categories[$r['catRef']] ?? '') . "</categorie>";
        $lines[] = "  </concours>";
    }
    $lines[] = "</concours>";
    return implode("\n", $lines);
}

function runQ3(SimpleXMLElement $xml, array $membres): string {
    $lines = ["<resultats>"];
    foreach ($xml->concours->concours as $c) {
        $coeff = (float)$c['coefficient'];
        $lines[] = "  <concours>";
        $lines[] = "    <titre>" . htmlspecialchars((string)$c->titre) . "</titre>";
        foreach ($c->participants->participant as $p) {
            $ref   = (string)$p['membreRef'];
            $score = ((int)$p->complexite + (int)$p->tempsExecution) * $coeff;
            $nom   = isset($membres[$ref])
                     ? htmlspecialchars($membres[$ref]['prenom'] . ' ' . $membres[$ref]['nom'])
                     : htmlspecialchars($ref);
            $lines[] = "    <participant>";
            $lines[] = "      <nom>$nom</nom>";
            $lines[] = "      <complexite>" . (int)$p->complexite . "</complexite>";
            $lines[] = "      <tempsExecution>" . (int)$p->tempsExecution . "</tempsExecution>";
            $lines[] = "      <score>" . number_format($score, 2, '.', '') . "</score>";
            $lines[] = "    </participant>";
        }
        $lines[] = "  </concours>";
    }
    $lines[] = "</resultats>";
    return implode("\n", $lines);
}

function runQ4(SimpleXMLElement $xml, array $membres): string {
    $lines = ["<vainqueurs>"];
    foreach ($xml->concours->concours as $c) {
        $coeff  = (float)$c['coefficient'];
        $scores = [];
        foreach ($c->participants->participant as $p) {
            $scores[] = ((int)$p->complexite + (int)$p->tempsExecution) * $coeff;
        }
        $max = !empty($scores) ? max($scores) : 0;
        $lines[] = "  <concours>";
        $lines[] = "    <titre>" . htmlspecialchars((string)$c->titre) . "</titre>";
        foreach ($c->participants->participant as $p) {
            $score = ((int)$p->complexite + (int)$p->tempsExecution) * $coeff;
            if ($score === $max) {
                $ref = (string)$p['membreRef'];
                $nom = isset($membres[$ref]) ? htmlspecialchars($membres[$ref]['nom'])    : $ref;
                $pre = isset($membres[$ref]) ? htmlspecialchars($membres[$ref]['prenom']) : '';
                $lines[] = "    <vainqueur>";
                $lines[] = "      <nom>$nom</nom>";
                $lines[] = "      <prenom>$pre</prenom>";
                $lines[] = "      <score>" . number_format($score, 2, '.', '') . "</score>";
                $lines[] = "    </vainqueur>";
            }
        }
        $lines[] = "  </concours>";
    }
    $lines[] = "</vainqueurs>";
    return implode("\n", $lines);
}

function runQ5(SimpleXMLElement $xml, array $categories, array $membres, string $libelle): string {
    $found = [];
    foreach ($membres as $m) {
        if (($categories[$m['catRef']] ?? '') === $libelle) {
            $found[] = $m;
        }
    }
    usort($found, fn($a, $b) => strcmp($a['nom'], $b['nom']) ?: strcmp($a['prenom'], $b['prenom']));
    $lines = ["<membres>"];
    foreach ($found as $m) {
        $lines[] = "  <membre>";
        $lines[] = "    <nom>" . htmlspecialchars($m['nom']) . "</nom>";
        $lines[] = "    <prenom>" . htmlspecialchars($m['prenom']) . "</prenom>";
        $lines[] = "  </membre>";
    }
    $lines[] = "</membres>";
    return implode("\n", $lines);
}

/* ---- Requêtes prédéfinies ---- */
$predefQueries = [
    'Q1' => [
        'label' => 'Q1 — Liste des membres',
        'xquery' => "for \$m in doc(\"club.xml\")//membre\nlet \$cat := doc(\"club.xml\")//categorie[@id = \$m/@categorieRef]\nreturn\n<membre id=\"{\$m/@id}\">\n  <nomComplet>{data(\$m/prenom)} {data(\$m/nom)}</nomComplet>\n  <email>{data(\$m/email)}</email>\n  <categorie>{data(\$cat/@libelle)}</categorie>\n</membre>",
    ],
    'Q2' => [
        'label' => 'Q2 — Concours triés par date',
        'xquery' => "for \$c in doc(\"club.xml\")//concours/concours\nlet \$cat := doc(\"club.xml\")//categorie[@id = \$c/@categorieRef]\norder by \$c/@date\nreturn\n<concours>\n  <titre>{data(\$c/titre)}</titre>\n  <date>{data(\$c/@date)}</date>\n  <coefficient>{data(\$c/@coefficient)}</coefficient>\n  <categorie>{data(\$cat/@libelle)}</categorie>\n</concours>",
    ],
    'Q3' => [
        'label' => 'Q3 — Scores des participants',
        'xquery' => "for \$c in doc(\"club.xml\")//concours/concours\nfor \$p in \$c/participants/participant\nlet \$m := doc(\"club.xml\")//membre[@id = \$p/@membreRef]\nlet \$score := (number(\$p/complexite) + number(\$p/tempsExecution)) * number(\$c/@coefficient)\nreturn\n<participant>\n  <concours>{data(\$c/titre)}</concours>\n  <nom>{data(\$m/prenom)} {data(\$m/nom)}</nom>\n  <score>{format-number(\$score,\"0.00\")}</score>\n</participant>",
    ],
    'Q4' => [
        'label' => 'Q4 — Vainqueurs',
        'xquery' => "for \$c in doc(\"club.xml\")//concours/concours\nlet \$max := max(for \$p in \$c/participants/participant return (number(\$p/complexite)+number(\$p/tempsExecution))*number(\$c/@coefficient))\nfor \$p in \$c/participants/participant\nlet \$score := (number(\$p/complexite)+number(\$p/tempsExecution))*number(\$c/@coefficient)\nwhere \$score = \$max\nlet \$m := doc(\"club.xml\")//membre[@id=\$p/@membreRef]\nreturn\n<vainqueur concours=\"{data(\$c/titre)}\">\n  <nom>{data(\$m/nom)}</nom>\n  <prenom>{data(\$m/prenom)}</prenom>\n  <score>{format-number(\$score,\"0.00\")}</score>\n</vainqueur>",
    ],
    'Q5' => [
        'label' => 'Q5 — Membres par catégorie (triés)',
        'xquery' => "declare variable \$categorie := \"Intelligence Artificielle\";\nfor \$m in doc(\"club.xml\")//membre\nlet \$cat := doc(\"club.xml\")//categorie[@id=\$m/@categorieRef]\nwhere \$cat/@libelle = \$categorie\norder by \$m/nom, \$m/prenom\nreturn\n<membre>\n  <nom>{data(\$m/nom)}</nom>\n  <prenom>{data(\$m/prenom)}</prenom>\n</membre>",
    ],
];

/* ---- Traitement ---- */
$result        = '';
$resultLabel   = '';
$freeQuery     = '';
$activePredef  = '';
$q5Category    = $_POST['q5_category'] ?? array_key_first($categories);

if (isset($_POST['predef'])) {
    $activePredef = $_POST['predef'];
    $resultLabel  = $predefQueries[$activePredef]['label'] ?? '';

    $result = match($activePredef) {
        'Q1' => runQ1($xml, $categories),
        'Q2' => runQ2($xml, $categories),
        'Q3' => runQ3($xml, $membres),
        'Q4' => runQ4($xml, $membres),
        'Q5' => runQ5($xml, $categories, $membres, $q5Category),
        default => '',
    };

    $freeQuery = $predefQueries[$activePredef]['xquery'] ?? '';

}

/* ---- Rendu ---- */
$pageTitle  = 'Requêtes XQuery';
$activePage = 'requete';
$pageCSS    = 'requete.css';

require 'layout.php';
?>

<main class="container">

    <h1 class="page-title">Requêtes XQuery</h1>

    <div class="req-layout">

        <!-- ========== Panneau gauche : requêtes prédéfinies ========== -->
        <aside class="predef-panel card">

            <h2 class="panel-title">Requêtes prédéfinies</h2>
            <p class="panel-hint">Résultats calculés par PHP/SimpleXML, identiques aux requêtes XQuery du TP.</p>

            <?php foreach ($predefQueries as $key => $q): ?>
            <form method="POST" class="predef-form">
                <input type="hidden" name="predef" value="<?= $key ?>">
                <?php if ($key === 'Q5'): ?>
                <div class="q5-select">
                    <label for="q5_cat_<?= $key ?>">Catégorie :</label>
                    <select name="q5_category" id="q5_cat_<?= $key ?>">
                        <?php foreach ($categories as $id => $lib): ?>
                        <option value="<?= htmlspecialchars($lib) ?>"
                                <?= ($q5Category === $lib) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lib) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <button type="submit"
                        class="predef-btn <?= $activePredef === $key ? 'predef-btn--active' : '' ?>">
                    <span class="predef-key"><?= $key ?></span>
                    <span class="predef-label"><?= htmlspecialchars($q['label']) ?></span>
                </button>
            </form>
            <?php endforeach; ?>

        </aside>

        <!-- ========== Panneau droit : zone de requête + résultat ========== -->
        <section class="result-panel">

            <!-- Zone de saisie libre -->
            <div class="card free-card">
                <h2 class="panel-title">Zone de requête libre</h2>
                <form method="POST" id="freeForm">
                    <div class="editor-wrap">
                        <textarea name="requete" id="queryEditor" rows="10"
                                  placeholder="Saisir une requête XQuery…"><?= htmlspecialchars($freeQuery) ?></textarea>
                    </div>
                </form>
            </div>

            <!-- Résultat -->
            <?php if ($result || $resultLabel): ?>
            <div class="card result-card">
                <div class="result-header">
                    <h2 class="panel-title"><?= htmlspecialchars($resultLabel) ?></h2>
                    <span class="result-count">
                        <?= substr_count($result, "\n") + 1 ?> lignes
                    </span>
                </div>
                <div class="result-body">
                    <pre class="xml-output"><?= htmlspecialchars($result) ?></pre>
                </div>
            </div>
            <?php endif; ?>

        </section>

    </div>

</main>

</body>
</html>
