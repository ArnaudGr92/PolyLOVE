<?php

require_once __DIR__ . '/includes/verifUtilisateur.php';
require_once __DIR__ . "/includes/fonction.php";
require_once __DIR__ . "/includes/bdd.php";


$numero_etudiant = (string) $_SESSION['numero_etudiant'];

//Récuperer les infos depuis la session
$prenomUser = $_SESSION['prenom'] ?? '';
$nomUser    = $_SESSION['nom'] ?? '';
$roleUser   = $_SESSION['role'];
$isComplet  = (bool) $_SESSION['est_complet'];
$isPremium  = ($roleUser === 'polypremium');

// Liste des matchs réciproques (PolyCœurs mutuels)
$matchs = [];
$sqlMatchs = "SELECT u.numero_etudiant, u.prenom, u.nom, u.date_naissance, u.genre, u.bio,
                     u.ville, u.filiere, u.promo, u.photo_profil,
                     e.nom AS ecole_nom, e.ville AS ecole_ville,
                     GREATEST(i1.created_at, i2.created_at) AS date_match,
                     (SELECT p.chemin_fichier
                      FROM photos p
                      WHERE p.utilisateur_numero = u.numero_etudiant
                      ORDER BY p.est_principale DESC, p.ordre ASC, p.id ASC
                      LIMIT 1) AS photo_galerie
              FROM interactions i1
              INNER JOIN interactions i2
                  ON i1.utilisateur_source = i2.utilisateur_cible
                 AND i1.utilisateur_cible = i2.utilisateur_source
              INNER JOIN utilisateurs u
                  ON u.numero_etudiant = i1.utilisateur_cible
              LEFT JOIN ecoles e
                  ON u.ecole_id = e.id
              WHERE i1.utilisateur_source = ?
                AND i1.est_polyCoeur = 1
                AND i2.est_polyCoeur = 1
              ORDER BY date_match DESC";

$stmtMatchs = mysqli_prepare($bdd, $sqlMatchs);


if ($stmtMatchs) {
    mysqli_stmt_bind_param($stmtMatchs, "s", $numero_etudiant);
    mysqli_stmt_execute($stmtMatchs);
    
    $resMatchs = mysqli_stmt_get_result($stmtMatchs);
    
    if ($resMatchs) {
        while ($row = mysqli_fetch_assoc($resMatchs)) {
            $matchs[] = $row; //créer un tableau contenant tous les matchs
        }
    }
    mysqli_stmt_close($stmtMatchs);
}

mysqli_close($bdd);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes PolyMatchs - PolyL♥VE</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="overflow-x-hidden">

    <div class="d-flex flex-column flex-md-row min-vh-100">

        <!-- BARRE LATÉRALE -->
        <?php require_once 'includes/sidebar.php'; ?>

        <!-- CONTENU PRINCIPAL : UNIQUEMENT LES MATCHS -->
        <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
            <div class="container-xl">

                <div class="card p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-2 border-bottom">
                        <div>
                            <h1 class="h3 fw-bolder mb-1">
                                Tes PolyMatchs <span class="text-pink">💞</span>
                            </h1>
                            <p class="text-muted-custom small mb-0">
                                Quand deux PolyLoveurs s'envoient un PolyCœur, c'est un PolyMatch !
                            </p>
                        </div>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold"
                            style="background-color: var(--bg-tint); color: var(--pink-dark);">
                            <?= count($matchs) ?> match<?= count($matchs) > 1 ? 's' : '' ?>
                        </span>
                    </div>

                    <?php if (!empty($matchs)): ?>
                        <div class="row g-4" id="matches">
                            <?php foreach ($matchs as $m): ?>
                                <?php
                                $prenomMatch = htmlspecialchars($m['prenom'] ?? '', ENT_QUOTES, 'UTF-8');
                                $nomMatch = htmlspecialchars($m['nom'] ?? '', ENT_QUOTES, 'UTF-8');
                                $ageMatch = calculerAge($m['date_naissance'] ?? null);
                                $titreMatch = $prenomMatch . ($nomMatch ? ' ' . $nomMatch : '') . ($ageMatch !== null ? ', ' . $ageMatch . ' ans' : '');
                                $numeroMatch = htmlspecialchars((string) ($m['numero_etudiant'] ?? ''), ENT_QUOTES, 'UTF-8');
                                $ecoleMatch = htmlspecialchars($m['ecole_nom'] ?? 'École non renseignée', ENT_QUOTES, 'UTF-8');
                                
                                $formationParts = array_filter([
                                    $m['promo'] && $m['promo'] !== 'Non renseignée' ? $m['promo'] : null,
                                    $m['filiere'] ?: null,
                                    $m['ville'] ?: ($m['ecole_ville'] ?: null),
                                ]);
                               
                                $sousTitre = $ecoleMatch . (!empty($formationParts) ? ' • ' . htmlspecialchars(implode(' • ', $formationParts), ENT_QUOTES, 'UTF-8') : '');

                                $bioAffichage = trim((string) $m['bio']) ?? 'Aucune bio renseignée.';
                                
                                $photoMatch = !empty($m['photo_profil'])
                                ? '/uploads/profils/' . $m['photo_profil']
                                : '/images/anonymous_user.png';

                                $dateMatchFormatted = !empty($m['date_match'])
                                    ? date('d/m/Y', strtotime($m['date_match']))
                                    : '';
                                ?>
                                
                                <div class="col-md-6 col-xl-4">
                                    <article class="card text-center h-100 p-4 border" style="background-color: #FFFBFD;">
                                        <img class="avatar mx-auto mb-3 border border-4 border-white shadow-sm object-fit-cover"
                                            style="width: 100px; height: 100px;"
                                            src="<?= $photoMatch ?>"
                                            alt="<?= $prenomMatch ?>">
                                        <h3 class="h5 fw-bold mb-1"><?= $titreMatch ?></h3>
                                        <p class="small text-muted-custom mb-3"><?= $sousTitre ?></p>
                                        <div class="mb-3">
                                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                                style="background-color: var(--bg-tint); color: var(--pink-dark);">
                                                Match 💞<?= $dateMatchFormatted ? ' • ' . $dateMatchFormatted : '' ?>
                                            </span>
                                        </div>
                                        <form action="action/traitementRdv.php" method="post" class="mt-auto pt-3 border-top">
                                            <input type="hidden" name="invite" value="<?= htmlspecialchars((string) ($m['numero_etudiant'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

                                            <div class="p-3 rounded-4" style="background-color: var(--bg-tint);">
                                                <input type="hidden" name="receveur" value="<?= htmlspecialchars((string) ($numeroMatch), ENT_QUOTES, 'UTF-8') ?>">
                                                <label for="date_rdv" class="form-label small fw-semibold d-block mb-2" style="color: var(--pink-dark);">
                                                    📅 Proposer un rendez-vous
                                                </label>

                                                <input type="date"
                                                    name="date_rdv"
                                                    id="date_rdv"
                                                    min="<?= date('Y-m-d') ?>"
                                                    class="form-control form-control-sm text-center rounded-pill border-0 shadow-sm mb-2 py-2"
                                                    required>

                                                <button type="submit" class="btn btn-pink btn-sm w-100 rounded-pill py-2 fw-semibold">
                                                    💌 Envoyer l'invitation
                                                </button>
                                            </div>
                                        </form>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted-custom mb-0">
                            Tu n'as encore aucun PolyMatch pour le moment.
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>