<?php
session_start();

if (!isset($_SESSION['numero_etudiant']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'polyadmin') {
    header('Location: connexion.php');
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
mysqli_set_charset($bdd, "utf8");

// Nombre d'étudiants inscrits
$nbEtudiants = 0;
$resEtudiants = mysqli_query($bdd, "SELECT COUNT(*) AS total FROM utilisateurs WHERE role != 'polyadmin' OR role IS NULL");
if ($resEtudiants && $row = mysqli_fetch_assoc($resEtudiants)) {
    $nbEtudiants = (int) $row['total'];
}

// Répartition par école (si table ecoles(id, nom) et colonne ecole_id existent)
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

$prenomAdmin = htmlspecialchars($_SESSION['prenom'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$nomAdmin = htmlspecialchars($_SESSION['nom'] ?? 'PolyLOVE', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard - PolyL♥VE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="overflow-x-hidden">

<div class="d-flex flex-column flex-md-row min-vh-100">

    <!-- BARRE LATÉRALE ADMIN -->
    <aside class="sidebar d-flex flex-column p-3 p-md-4 sticky-md-top vh-md-100">
        <div class="mb-4 px-2">
            <a href="index.html" class="d-inline-block">
                <img src="images/logo.png" alt="Logo PolyLOVE" width="160">
            </a>
            <small class="d-block text-muted-custom mt-1">Administration Polytech</small>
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
            <a href="accueil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>🏠</span> <span>Retour à l'app</span>
            </a>
        </nav>

        <div class="mt-auto pt-3 border-top d-none d-md-block">
            <div class="d-flex align-items-center gap-3">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100"
                     alt="Photo admin" class="avatar avatar-sm">
                <div>
                    <strong class="d-block small"><?= $prenomAdmin . ' ' . $nomAdmin ?></strong>
                    <span class="text-muted-custom" style="font-size: 11px;">Modération</span>
                </div>
            </div>
            <a href="connexion.php" class="btn btn-pink-soft w-100 mt-3 py-2">
                ↪ Déconnexion
            </a>
        </div>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
        <div class="container-xl">

            <header class="d-flex justify-content-between align-items-center mb-4 pb-2">
                <div>
                    <h2 class="h3 fw-bolder mb-1">Dashboard</h2>
                    <p class="text-muted-custom small mb-0">Vue d'ensemble de l'activité du réseau PolyL♥VE</p>
                </div>
                <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: var(--bg-tint); color: var(--pink-dark);">
                    🛡️ Espace Admin
                </span>
            </header>

            <!-- 4 CARTES KPI -->
            <section class="row g-4 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card p-4 h-100">
                        <span class="text-muted-custom small">Étudiants inscrits</span>
                        <div class="fs-2 fw-bolder text-pink my-1"><?= number_format($nbEtudiants, 0, ',', ' ') ?></div>
                        <small class="text-muted-custom">Base polymatch</small>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card p-4 h-100">
                        <span class="text-muted-custom small">Matchs créés</span>
                        <div class="fs-2 fw-bolder text-pink my-1">386</div>
                        <small class="text-muted-custom">À relier à ta table matchs</small>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card p-4 h-100">
                        <span class="text-muted-custom small">PolyCœurs aujourd'hui</span>
                        <div class="fs-2 fw-bolder text-pink my-1">512</div>
                        <small class="text-muted-custom">À relier à ta table likes</small>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card p-4 h-100">
                        <span class="text-muted-custom small">Comptes en attente</span>
                        <div class="fs-2 fw-bolder text-pink my-1">7</div>
                        <small class="text-muted-custom">Vérification n° étudiant</small>
                    </div>
                </div>
            </section>

            <!-- RÉPARTITION PAR ÉCOLE & MODÉRATION -->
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
                    <div class="card p-4 h-100 d-flex flex-column">
                        <h3 class="h5 fw-bold mb-3">⚠️ À traiter</h3>

                        <div class="d-flex flex-column gap-3 mb-4">
                            <div class="p-3 rounded-4 border" style="background-color: #FFFBFD;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="small">Signalement profil</strong>
                                    <span class="badge rounded-pill text-bg-warning">À vérifier</span>
                                </div>
                                <p class="small text-muted-custom mb-0">
                                    Bio inappropriée signalée sur un compte étudiant.
                                </p>
                            </div>

                            <div class="p-3 rounded-4 border" style="background-color: #FFFBFD;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="small">Numéros étudiants</strong>
                                    <span class="badge rounded-pill" style="background-color: var(--bg-tint); color: var(--pink-dark);">En attente</span>
                                </div>
                                <p class="small text-muted-custom mb-0">
                                    Nouvelles inscriptions à valider pour l'accès complet.
                                </p>
                            </div>
                        </div>

                        <a href="utilisateurs.php" class="btn btn-pink w-100 mt-auto py-2">
                            Gérer les utilisateurs →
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