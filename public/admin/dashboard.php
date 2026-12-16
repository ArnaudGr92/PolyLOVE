<?php
session_start();

if (!isset($_SESSION['numero_etudiant']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'polyadmin') {
    header('Location: ../connexion.php');
    exit;
}

$host = 'db';
$user = "app_user";
$pass = "app_password";
$base = "polymatch";

$bdd = mysqli_connect($host, $user, $pass, $base);
if (!$bdd) {
    die('Echec de connexion au serveur de base de données: ' . mysqli_connect_error() . ' ' . mysqli_connect_errno());
}
mysqli_set_charset($bdd, "utf8mb4");

function resolvePhotoUrl(?string $photoPath, string $fallback = '/images/anonymous_user.png'): string
{
    $photoPath = trim((string) $photoPath);
    if ($photoPath === '') {
        return $fallback;
    }
    if (preg_match('#^https?://#i', $photoPath)) {
        return $photoPath;
    }
    if (preg_match('#^/?(uploads|images|img)/#i', $photoPath)) {
        return '/' . ltrim($photoPath, '/');
    }
    return '/uploads/profils/' . $photoPath;
}

// 1. Nombre d'étudiants inscrits
$nbEtudiants = 0;
$resEtudiants = mysqli_query($bdd, "SELECT COUNT(*) AS total FROM utilisateurs WHERE role != 'polyadmin' OR role IS NULL");
if ($resEtudiants && $row = mysqli_fetch_assoc($resEtudiants)) {
    $nbEtudiants = (int) $row['total'];
}

// 2. Nombre de PolyMatchs (PolyCœurs mutuels)
$nbMatchs = 0;
$sqlMatchs = "SELECT COUNT(*) AS total
              FROM interactions i1
              INNER JOIN interactions i2
                  ON i1.utilisateur_source = i2.utilisateur_cible
                 AND i1.utilisateur_cible = i2.utilisateur_source
              WHERE i1.est_polyCoeur = 1
                AND i2.est_polyCoeur = 1
                AND i1.utilisateur_source < i1.utilisateur_cible";
$resMatchs = mysqli_query($bdd, $sqlMatchs);
if ($resMatchs && $row = mysqli_fetch_assoc($resMatchs)) {
    $nbMatchs = (int) $row['total'];
}

// 3. Nombre de PolyCœurs aujourd'hui
$nbCoeursAujourdHui = 0;
$sqlCoeursJour = "SELECT COUNT(*) AS total
                  FROM interactions
                  WHERE est_polyCoeur = 1
                    AND DATE(created_at) = CURDATE()";
$resCoeursJour = mysqli_query($bdd, $sqlCoeursJour);
if ($resCoeursJour && $row = mysqli_fetch_assoc($resCoeursJour)) {
    $nbCoeursAujourdHui = (int) $row['total'];
}

// 4. Répartition par école Polytech
$repartitionEcole = [];
$totalEcole = 0;
$resEcole = mysqli_query(
    $bdd,
    "SELECT e.nom AS ecole_nom, COUNT(u.numero_etudiant) AS nb
     FROM utilisateurs u
     LEFT JOIN ecoles e ON u.ecole_id = e.id
     GROUP BY u.ecole_id, e.nom
     ORDER BY nb DESC"
);
if ($resEcole) {
    while ($row = mysqli_fetch_assoc($resEcole)) {
        $nomEcole = $row['ecole_nom'] ?: 'Non renseignée';
        $nb = (int) $row['nb'];
        $repartitionEcole[] = ['nom' => $nomEcole, 'nb' => $nb];
        $totalEcole += $nb;
    }
}

// 5. Polypopular du jour (le plus de PolyCœurs reçus aujourd'hui)
$polypopular = null;
$sqlPop = "SELECT u.numero_etudiant, u.prenom, u.nom, u.bio, u.photo_profil, e.nom AS ecole_nom,
                  (SELECT p.chemin_fichier
                   FROM photos p
                   WHERE p.utilisateur_numero = u.numero_etudiant
                   ORDER BY p.est_principale DESC, p.ordre ASC, p.id ASC
                   LIMIT 1) AS photo_galerie,
                  COUNT(i.id) AS nb_coeurs
           FROM interactions i
           INNER JOIN utilisateurs u ON i.utilisateur_cible = u.numero_etudiant
           LEFT JOIN ecoles e ON u.ecole_id = e.id
           WHERE i.est_polyCoeur = 1
             AND DATE(i.created_at) = CURDATE()
           GROUP BY u.numero_etudiant, u.prenom, u.nom, u.bio, u.photo_profil, e.nom
           ORDER BY nb_coeurs DESC, u.prenom ASC
           LIMIT 1";
$resPop = mysqli_query($bdd, $sqlPop);
if ($resPop && $rowPop = mysqli_fetch_assoc($resPop)) {
    $polypopular = $rowPop;
}

$prenomAdmin = htmlspecialchars($_SESSION['prenom'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$nomAdmin = htmlspecialchars($_SESSION['nom'] ?? 'PolyLOVE', ENT_QUOTES, 'UTF-8');
$photoAdminUrl = htmlspecialchars(resolvePhotoUrl($_SESSION['path_img'] ?? $_SESSION['photo_profil'] ?? null), ENT_QUOTES, 'UTF-8');

if ($polypopular) {
    $nomCompletPop = trim(($polypopular['prenom'] ?? '') . ' ' . ($polypopular['nom'] ?? ''));
    $bioPolypopular = trim((string) ($polypopular['bio'] ?? '')) !== ''
        ? $polypopular['bio']
        : "Aucune bio renseignée pour ce profil.";
    $nbCoeursJourPolypopular = (int) ($polypopular['nb_coeurs'] ?? 0);
    $rawPhotoPop = !empty($polypopular['photo_profil']) ? $polypopular['photo_profil'] : ($polypopular['photo_galerie'] ?? null);
    $photoPolypopularUrl = htmlspecialchars(resolvePhotoUrl($rawPhotoPop), ENT_QUOTES, 'UTF-8');
} else {
    $nomCompletPop = "Aucun Polypopular";
    $bioPolypopular = "Aucun PolyCœur reçu aujourd'hui pour le moment.";
    $nbCoeursJourPolypopular = 0;
    $photoPolypopularUrl = "/images/anonymous_user.png";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard - PolyL♥VE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="overflow-x-hidden">

<div class="d-flex flex-column flex-md-row min-vh-100">

    <!-- BARRE LATÉRALE ADMIN -->
    <aside class="sidebar d-flex flex-column p-3 p-md-4 sticky-md-top vh-md-100">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3 mb-md-4 px-1 px-md-2">
            <div>
                <a href="../index.html" class="d-inline-block">
                    <img src="../images/logo.png" alt="PolyLOVE — Retour à l'accueil" width="160" class="img-fluid" style="max-width: 160px;">
                </a>
                <small class="d-block text-muted-custom mt-1">Administration Polytech</small>
            </div>
            <div class="d-flex d-md-none align-items-center gap-2 flex-shrink-0">
                <img src="<?= $photoAdminUrl ?>"
                     alt="Photo de profil de <?= trim($prenomAdmin . ' ' . $nomAdmin) ?> (administrateur)" class="avatar avatar-sm object-fit-cover">
                <a href="../action/deconnexion.php" class="btn btn-pink-soft btn-sm px-3 py-2" title="Déconnexion" aria-label="Déconnexion">
                    ↪
                </a>
            </div>
        </div>

        <p class="text-uppercase fw-bold text-muted-custom small px-2 mb-2 d-none d-md-block" style="letter-spacing: 1px;">
            Administration
        </p>

        <nav class="nav flex-row flex-md-column gap-1 mb-md-4 overflow-x-auto flex-nowrap">
            <a href="dashboard.php" class="nav-link active d-flex align-items-center gap-2 px-3 py-2">
                <span>📊</span> <span>Dashboard</span>
            </a>
            <a href="utilisateurs.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>👥</span> <span>Utilisateurs</span>
            </a>
        </nav>

        <p class="text-uppercase fw-bold text-muted-custom small px-2 mb-2 d-none d-md-block" style="letter-spacing: 1px;">
            Application
        </p>

        <nav class="nav flex-row flex-md-column gap-1 overflow-x-auto flex-nowrap">
            <a href="../accueil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>🏠</span> <span>Retour à l'app</span>
            </a>
        </nav>

        <div class="mt-auto pt-3 border-top d-none d-md-block">
            <div class="d-flex align-items-center gap-3">
                <img src="<?= $photoAdminUrl ?>"
                     alt="Photo de profil de <?= trim($prenomAdmin . ' ' . $nomAdmin) ?> (administrateur)" class="avatar avatar-sm object-fit-cover">
                <div>
                    <strong class="d-block small"><?= $prenomAdmin . ' ' . $nomAdmin ?></strong>
                    <span class="text-muted-custom" style="font-size: 11px;">Modération</span>
                </div>
            </div>
            <a href="../action/deconnexion.php" class="btn btn-pink-soft w-100 mt-3 py-2">
                ↪ Déconnexion
            </a>
        </div>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
        <div class="container-xl">

            <header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-2">
                <div>
                    <h2 class="h3 fw-bolder mb-1">Dashboard</h2>
                    <p class="text-muted-custom small mb-0">Vue d'ensemble de l'activité du réseau PolyL♥VE</p>
                </div>
                <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: var(--bg-tint); color: var(--pink-dark);">
                    🛡️ Espace Admin
                </span>
            </header>

            <!-- 3 CARTES KPI -->
            <section class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card p-4 h-100">
                        <span class="text-muted-custom small">Étudiants inscrits</span>
                        <div class="fs-2 fw-bolder text-pink my-1"><?= number_format($nbEtudiants, 0, ',', ' ') ?></div>
                        <small class="text-muted-custom">Base polymatch</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-4 h-100">
                        <span class="text-muted-custom small">PolyMatchs créés</span>
                        <div class="fs-2 fw-bolder text-pink my-1"><?= number_format($nbMatchs, 0, ',', ' ') ?></div>
                        <small class="text-muted-custom">PolyCœurs mutuels</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-4 h-100">
                        <span class="text-muted-custom small">PolyCœurs aujourd'hui</span>
                        <div class="fs-2 fw-bolder text-pink my-1"><?= number_format($nbCoeursAujourdHui, 0, ',', ' ') ?></div>
                        <small class="text-muted-custom">Interactions du jour</small>
                    </div>
                </div>
            </section>

            <!-- RÉPARTITION PAR ÉCOLE & POLYPOPULAR DU JOUR -->
            <div class="row g-4">

                <div class="col-lg-7">
                    <div class="card p-4 h-100">
                        <h3 class="h5 fw-bold mb-4">🏫 Répartition par école Polytech</h3>

                        <?php if (!empty($repartitionEcole) && $totalEcole > 0): ?>
                            <?php foreach ($repartitionEcole as $item): ?>
                                <?php $pct = round(($item['nb'] / $totalEcole) * 100); ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="fw-semibold"><?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="text-pink fw-bold"><?= (int) $item['nb'] ?> (<?= $pct ?> %)</span>
                                    </div>
                                    <div class="progress rounded-pill" style="height: 10px; background-color: var(--bg-tint);">
                                        <div class="progress-bar rounded-pill" style="width: <?= $pct ?>%; background-color: var(--pink);"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted-custom small mb-0">Aucune donnée d'école trouvée en base pour le moment.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card p-4 h-100 d-flex flex-column gap-3">
                        <h3 class="h5 fw-bold mb-0">PolyPopular du jour</h3>

                        <!-- Conteneur rose : photo à gauche + rectangle blanc à droite -->
                        <div class="p-2 p-sm-3 rounded-4 d-flex flex-column flex-sm-row align-items-center gap-3 text-center text-sm-start">
                            <img src="<?= $photoPolypopularUrl ?>"
                                 alt="<?= $polypopular ? 'Photo de profil de ' . htmlspecialchars($nomCompletPop, ENT_QUOTES, 'UTF-8') . ' — PolyPopular du jour' : 'Aucun PolyPopular du jour' ?>"
                                 class="rounded-circle object-fit-cover flex-shrink-0"
                                 style="width: 60px; height: 60px;">

                            <div class="p-3 rounded-4 border flex-grow-1 w-100" style="background-color: #FFFBFD;">
                                <div class="d-flex flex-wrap justify-content-center justify-content-sm-between align-items-center gap-2 mb-1">
                                    <strong class="small"><?= htmlspecialchars($nomCompletPop, ENT_QUOTES, 'UTF-8') ?></strong>
                                    <span class="badge rounded-pill text-bg-success">Polyloveur</span>
                                </div>
                                <p class="small text-muted-custom mb-0">
                                    <?= htmlspecialchars($bioPolypopular, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>
                        </div>

                        <!-- Nombre de PolyCœurs du jour en dessous des deux -->
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 rounded-4 border mb-3" style="background-color: #FFFBFD;">
                            <span class="small text-muted-custom fw-semibold">PolyCœurs reçus aujourd'hui</span>
                            <span class="fw-bolder fs-5 text-pink">♥ <?= (int) $nbCoeursJourPolypopular ?></span>
                        </div>

                        <a href="utilisateurs.php" class="btn btn-pink w-100 py-2">
                            Rechercher Profil →
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>