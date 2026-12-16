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

function badgeStyleForRole(string $role): array
{
    return match ($role) {
        'polyloveur'  => ['style' => 'background-color: #FF1E8A; color: #FFFFFF;', 'class' => ''],
        'polycupidon' => ['style' => 'background-color: #FF8A9E; color: #4A0E1C;', 'class' => ''],
        'polypremium' => ['style' => 'background-color: #7C3AED; color: #FFFFFF;', 'class' => ''],
        'polyadmin'   => ['style' => '', 'class' => 'text-bg-danger'],
        default       => ['style' => '', 'class' => 'text-bg-secondary'],
    };
}

// Récupération des utilisateurs + photo de profil / photo principale
$utilisateurs = [];
$queryUsers = "SELECT u.numero_etudiant, u.prenom, u.nom, u.role, u.date_naissance, u.genre,
                      u.ecole_id, u.photo_profil, e.nom AS ecole_nom,
                      (SELECT p.chemin_fichier
                       FROM photos p
                       WHERE p.utilisateur_numero = u.numero_etudiant
                       ORDER BY p.est_principale DESC, p.ordre ASC, p.id ASC
                       LIMIT 1) AS photo_galerie
               FROM utilisateurs u
               LEFT JOIN ecoles e ON u.ecole_id = e.id
               ORDER BY u.nom ASC, u.prenom ASC";
$resUsers = mysqli_query($bdd, $queryUsers);

// Repli si la table ecoles ou photos n'existe pas encore
if ($resUsers === false) {
    $resUsers = mysqli_query(
        $bdd,
        "SELECT u.numero_etudiant, u.prenom, u.nom, u.role, u.date_naissance, u.genre,
                u.ecole_id, u.photo_profil, e.nom AS ecole_nom
         FROM utilisateurs u
         LEFT JOIN ecoles e ON u.ecole_id = e.id
         ORDER BY u.nom ASC, u.prenom ASC"
    );
}

if ($resUsers === false) {
    $resUsers = mysqli_query(
        $bdd,
        "SELECT numero_etudiant, prenom, nom, role, date_naissance, genre, ecole_id
         FROM utilisateurs
         ORDER BY nom ASC, prenom ASC"
    );
}

if ($resUsers) {
    while ($row = mysqli_fetch_assoc($resUsers)) {
        $utilisateurs[] = $row;
    }
}

$prenomAdmin = htmlspecialchars($_SESSION['prenom'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
$nomAdmin = htmlspecialchars($_SESSION['nom'] ?? 'PolyLOVE', ENT_QUOTES, 'UTF-8');
$photoAdminUrl = htmlspecialchars(resolvePhotoUrl($_SESSION['path_img'] ?? $_SESSION['photo_profil'] ?? null), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Utilisateurs - PolyL♥VE</title>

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
            <a href="dashboard.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>📊</span> <span>Dashboard</span>
            </a>
            <a href="utilisateurs.php" class="nav-link active d-flex align-items-center gap-2 px-3 py-2">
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
                    <h2 class="h3 fw-bolder mb-1">Utilisateurs</h2>
                    <p class="text-muted-custom small mb-0">Gestion des comptes étudiants et modération</p>
                </div>
                <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: var(--bg-tint); color: var(--pink-dark);">
                    <span id="userCount"><?= count($utilisateurs) ?></span> membres affichés
                </span>
            </header>

            <!-- FILTRES & RECHERCHE -->
            <div class="card p-4 mb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input id="searchInput" type="search" class="form-control"
                               placeholder="Rechercher par prénom, nom ou n° étudiant...">
                    </div>
                    <div class="col-md-6">
                        <input id="schoolFilter" type="search" class="form-control"
                               placeholder="Rechercher par Polytech">
                    </div>
                </div>
            </div>

            <!-- TABLEAU UTILISATEURS -->
            <div class="card p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 text-nowrap" id="usersTable">
                        <thead>
                            <tr class="text-muted-custom small">
                                <th>Étudiant</th>
                                <th>N° Étudiant</th>
                                <th>École</th>
                                <th>Rôle</th>
                            </tr>
                        </thead>
                        <tbody id="usersTbody">
                            <?php if (!empty($utilisateurs)): ?>
                                <?php foreach ($utilisateurs as $u): ?>
                                    <?php
                                    $prenom = htmlspecialchars($u['prenom'] ?? '', ENT_QUOTES, 'UTF-8');
                                    $nom = htmlspecialchars($u['nom'] ?? '', ENT_QUOTES, 'UTF-8');
                                    $numEtud = htmlspecialchars((string) ($u['numero_etudiant'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $ecole = htmlspecialchars($u['ecole_nom'] ?? ('École #' . ($u['ecole_id'] ?? '-')), ENT_QUOTES, 'UTF-8');
                                    $role = htmlspecialchars($u['role'] ?? 'polyloveur', ENT_QUOTES, 'UTF-8');
                                    $searchKey = htmlspecialchars(strtolower($prenom . ' ' . $nom . ' ' . $numEtud), ENT_QUOTES, 'UTF-8');
                                    $searchSchool = htmlspecialchars(strtolower($ecole), ENT_QUOTES, 'UTF-8');
                                    $rawPhoto = !empty($u['photo_profil']) ? $u['photo_profil'] : ($u['photo_galerie'] ?? null);
                                    $photoUrl = htmlspecialchars(resolvePhotoUrl($rawPhoto), ENT_QUOTES, 'UTF-8');
                                    $badgeRole = badgeStyleForRole($role);
                                    ?>
                                    <tr data-name="<?= $searchKey ?>" data-school="<?= $searchSchool ?>">
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= $photoUrl ?>"
                                                     alt="Photo de profil de <?= trim($prenom . ' ' . $nom) ?: 'cet étudiant' ?>" class="avatar avatar-sm object-fit-cover">
                                                <div>
                                                    <strong class="d-block small"><?= $prenom . ' ' . $nom ?></strong>
                                                    <span class="text-muted-custom" style="font-size: 11px;">
                                                        <?= htmlspecialchars($u['genre'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="small"><?= $numEtud ?></td>
                                        <td class="small"><?= $ecole ?></td>
                                        <td>
                                            <span class="badge rounded-pill <?= $badgeRole['class'] ?>" style="<?= $badgeRole['style'] ?>">
                                                <?= $role ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted-custom py-4">
                                        Aucun utilisateur trouvé dans la base.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const searchInput = document.getElementById("searchInput");
const schoolFilter = document.getElementById("schoolFilter");
const userCount = document.getElementById("userCount");

function filterUsers() {
    const query = searchInput.value.trim().toLowerCase();
    const school = schoolFilter.value.trim().toLowerCase();
    let visible = 0;

    document.querySelectorAll("#usersTbody tr[data-name]").forEach(row => {
        const matchQuery = !query || row.dataset.name.includes(query);
        const matchSchool = !school || (row.dataset.school && row.dataset.school.includes(school));
        const show = matchQuery && matchSchool;

        row.classList.toggle("d-none", !show);
        if (show) visible++;
    });

    userCount.textContent = visible;
}

searchInput.addEventListener("input", filterUsers);
schoolFilter.addEventListener("input", filterUsers);
</script>
</body>
</html>