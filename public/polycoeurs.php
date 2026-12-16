<?php

require_once __DIR__ . '/includes/verifUtilisateur.php';
require_once __DIR__ . "/includes/fonction.php";
require_once __DIR__ . "/includes/bdd.php";

$numeroConnecte = (string) $_SESSION['numero_etudiant'];

$prenomUser = $_SESSION['prenom'] ?? '';
$nomUser    = $_SESSION['nom'] ?? '';
$roleUser   = $_SESSION['role'];
$isComplet  = (bool) $_SESSION['est_complet'];
$isPremium  = ($roleUser === 'polypremium');
$img_path = $_SESSION['path_img'] ?? "./images/anonymous_user.png";


// Liste des PolyLoveurs qui ont reçu un PolyCœur de l'utilisateur connecté
$coeursEnvoyes = [];
$sqlEnvoyes = "SELECT u.numero_etudiant, u.prenom, u.nom, u.date_naissance, u.genre, u.bio,
                      u.ville, u.filiere, u.promo, u.photo_profil,
                      e.nom AS ecole_nom, e.ville AS ecole_ville,
                      i.created_at AS date_coeur,
                      (SELECT p.chemin_fichier
                       FROM photos p
                       WHERE p.utilisateur_numero = u.numero_etudiant
                       ORDER BY p.est_principale DESC, p.ordre ASC, p.id ASC
                       LIMIT 1) AS photo_galerie,
                      EXISTS (
                          SELECT 1
                          FROM interactions i_retour
                          WHERE i_retour.utilisateur_source = u.numero_etudiant
                            AND i_retour.utilisateur_cible = i.utilisateur_source
                            AND i_retour.est_polyCoeur = 1
                      ) AS est_match
               FROM interactions i
               INNER JOIN utilisateurs u ON i.utilisateur_cible = u.numero_etudiant
               LEFT JOIN ecoles e ON u.ecole_id = e.id
               WHERE i.utilisateur_source = ?
                 AND i.est_polyCoeur = 1
               ORDER BY i.created_at DESC";

$stmtEnvoyes = mysqli_prepare($bdd, $sqlEnvoyes);
if ($stmtEnvoyes) {
    mysqli_stmt_bind_param($stmtEnvoyes, "s", $numeroConnecte);
    mysqli_stmt_execute($stmtEnvoyes);
    $resEnvoyes = mysqli_stmt_get_result($stmtEnvoyes);
    
    if ($resEnvoyes) {
        while ($row = mysqli_fetch_assoc($resEnvoyes)) {
            $coeursEnvoyes[] = $row; //création d'un tableau avec tous les utilisateurs a qui on a envoyé un polycoeur.
        }
    }
    mysqli_stmt_close($stmtEnvoyes);
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolyCœurs envoyés - PolyL♥VE</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="overflow-x-hidden">

<div class="d-flex flex-column flex-md-row min-vh-100">

    <!-- BARRE LATÉRALE -->
    <?php require_once 'includes/sidebar.php'; ?>

    <!-- CONTENU PRINCIPAL : UN SEUL GROS BLOC -->
    <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
        <div class="container-xl">

            <div class="card p-3 p-sm-4 p-md-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-2 border-bottom">
                    <div>
                        <h1 class="h3 fw-bolder mb-1">
                            PolyLoveurs ayant reçu ton PolyCœur <span class="text-pink">❤️</span>
                        </h1>
                        <p class="text-muted-custom small mb-0">
                            Liste des profils à qui tu as envoyé un PolyCœur.
                        </p>
                    </div>
                    <span class="badge rounded-pill px-3 py-2 fw-semibold"
                          style="background-color: var(--bg-tint); color: var(--pink-dark);">
                        <?= count($coeursEnvoyes) ?> envoyé<?= count($coeursEnvoyes) > 1 ? 's' : '' ?>
                    </span>
                </div>

                <?php if (!empty($coeursEnvoyes)): ?>
                    <div class="row g-4" id="coeurs-envoyes">
                        <?php foreach ($coeursEnvoyes as $cible): ?>
                            <?php
                            $prenomCible = htmlspecialchars($cible['prenom'] ?? '', ENT_QUOTES, 'UTF-8');
                            $nomCible = htmlspecialchars($cible['nom'] ?? '', ENT_QUOTES, 'UTF-8');
                            $ageCible = calculerAge($cible['date_naissance'] ?? null);
                            $titreProfil = $prenomCible . ($nomCible ? ' ' . $nomCible : '') . ($ageCible !== null ? ', ' . $ageCible . ' ans' : '');

                            $ecoleCible = htmlspecialchars($cible['ecole_nom'] ?? 'École non renseignée', ENT_QUOTES, 'UTF-8');
                            $formationParts = array_filter([
                                $cible['promo'] && $cible['promo'] !== 'Non renseignée' ? $cible['promo'] : null,
                                $cible['filiere'] ?: null,
                                $cible['ville'] ?: ($cible['ecole_ville'] ?: null),
                            ]);
                            $sousTitre = $ecoleCible . (!empty($formationParts) ? ' • ' . htmlspecialchars(implode(' • ', $formationParts), ENT_QUOTES, 'UTF-8') : '');

                            $bioCible = trim((string) ($cible['bio'] ?? ''));
                            $bioAffichage = $bioCible !== '' ? htmlspecialchars($bioCible, ENT_QUOTES, 'UTF-8') : 'Aucune bio renseignée.';

                            $rawPhotoCible = !empty($cible['photo_profil'])
                                ? (preg_match('#^(https?://|/|uploads/|images/)#i', $cible['photo_profil'])
                                    ? $cible['photo_profil']
                                    : '/uploads/profils/' . $cible['photo_profil'])
                                : '/images/anonymous_user.png';
                            $photoCibleUrl = htmlspecialchars($rawPhotoCible, ENT_QUOTES, 'UTF-8');

                            $estMatch = !empty($cible['est_match']);
                            $dateCoeurFormatted = !empty($cible['date_coeur'])
                                ? date('d/m/Y', strtotime($cible['date_coeur']))
                                : '';
                            ?>
                            <div class="col-md-6 col-xl-4">
                                <article class="card text-center h-100 p-3 p-sm-4 border" style="background-color: #FFFBFD;">
                                    <img class="avatar mx-auto mb-3 border border-4 border-white shadow-sm object-fit-cover"
                                         style="width: 100px; height: 100px;"
                                         src="<?= $photoCibleUrl ?>"
                                         alt="Photo de profil de <?= trim($prenomCible . ' ' . $nomCible) ?: 'ce profil' ?>">
                                    <h3 class="h5 fw-bold mb-1"><?= $titreProfil ?></h3>
                                    <p class="small text-muted-custom mb-3"><?= $sousTitre ?></p>
                                    <div class="mb-3">
                                        <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                              style="background-color: var(--bg-tint); color: var(--pink-dark);">
                                            <?= $estMatch ? 'PolyMatch 💞' : 'PolyCœur ❤️' ?><?= $dateCoeurFormatted ? ' • ' . $dateCoeurFormatted : '' ?>
                                        </span>
                                    </div>
                                    <p class="small text-muted-custom mb-0">
                                        « <?= $bioAffichage ?> »
                                    </p>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted-custom mb-0">
                        Tu n'as encore envoyé aucun PolyCœur pour le moment.
                    </p>
                <?php endif; ?>
            </div>

        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>