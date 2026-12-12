<?php
session_start();

if (!isset($_SESSION['numero_etudiant'])) {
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
mysqli_set_charset($bdd, "utf8mb4");

function resolvePhotoUrl(?string $photoPath, string $fallback = 'images/anonymous_user.png'): string
{
    $photoPath = trim((string) $photoPath);
    if ($photoPath === '') {
        return $fallback;
    }
    if (preg_match('#^(https?://|/|uploads/|images/|img/)#i', $photoPath)) {
        return ltrim($photoPath, '/');
    }
    return 'uploads/profil/' . $photoPath;
}

function calculerAge(?string $dateNaissance): ?int
{
    if (!$dateNaissance) {
        return null;
    }
    try {
        $dob = new DateTime($dateNaissance);
        $now = new DateTime('today');
        return $dob->diff($now)->y;
    } catch (Exception $e) {
        return null;
    }
}

$numeroConnecte = (string) $_SESSION['numero_etudiant'];

// Infos de l'utilisateur connecté (pour la barre latérale)
$userConnecte = null;
$stmtMe = mysqli_prepare(
    $bdd,
    "SELECT u.numero_etudiant, u.prenom, u.nom, u.photo_profil, u.role,
            (SELECT p.chemin_fichier
             FROM photos p
             WHERE p.utilisateur_numero = u.numero_etudiant
             ORDER BY p.est_principale DESC, p.ordre ASC, p.id ASC
             LIMIT 1) AS photo_galerie
     FROM utilisateurs u
     WHERE u.numero_etudiant = ?
     LIMIT 1"
);
if ($stmtMe) {
    mysqli_stmt_bind_param($stmtMe, "s", $numeroConnecte);
    mysqli_stmt_execute($stmtMe);
    $resMe = mysqli_stmt_get_result($stmtMe);
    if ($resMe) {
        $userConnecte = mysqli_fetch_assoc($resMe);
    }
    mysqli_stmt_close($stmtMe);
}

$prenomMe = htmlspecialchars($userConnecte['prenom'] ?? ($_SESSION['prenom'] ?? 'Mon compte'), ENT_QUOTES, 'UTF-8');
$nomMe = htmlspecialchars($userConnecte['nom'] ?? ($_SESSION['nom'] ?? ''), ENT_QUOTES, 'UTF-8');
$roleMe = htmlspecialchars($userConnecte['role'] ?? ($_SESSION['role'] ?? 'polyloveur'), ENT_QUOTES, 'UTF-8');
$rawPhotoMe = !empty($userConnecte['photo_profil']) ? $userConnecte['photo_profil'] : ($userConnecte['photo_galerie'] ?? ($_SESSION['photo_profil'] ?? null));
$photoMeUrl = htmlspecialchars(resolvePhotoUrl($rawPhotoMe), ENT_QUOTES, 'UTF-8');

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
            $coeursEnvoyes[] = $row;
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
    <aside class="sidebar d-flex flex-column p-3 p-md-4 sticky-md-top vh-md-100">
        <div class="mb-4 px-2">
            <a href="index.html" class="d-inline-block">
                <img src="images/logo.png" alt="Logo PolyLOVE" width="160">
            </a>
            <small class="d-block text-muted-custom mt-1">La rencontre entre Polytech</small>
        </div>

        <p class="text-uppercase fw-bold text-muted-custom small px-2 mb-2 d-none d-md-block" style="letter-spacing: 1px;">
            Menu principal
        </p>

        <nav class="nav flex-row flex-md-column gap-1 mb-md-4 overflow-x-auto flex-nowrap">
            <a href="accueil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>🏠</span> <span>Accueil</span>
            </a>
            <a href="#decouvrir" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>🔎</span> <span>Découvrir</span>
            </a>
            <a href="polycoeurs.php" class="nav-link active d-flex align-items-center gap-2 px-3 py-2">
                <span>❤️</span> <span>Mes PolyCœurs</span>
            </a>
            <a href="matchs.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>💞</span> <span>Mes PolyMatchs</span>
            </a>
            <a href="messages.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>💬</span> <span>Messages</span>
            </a>
        </nav>

        <p class="text-uppercase fw-bold text-muted-custom small px-2 mb-2 d-none d-md-block" style="letter-spacing: 1px;">
            Mon espace
        </p>

        <nav class="nav flex-column gap-1 d-none d-md-flex">
            <a href="profil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>👤</span> <span>Mon profil</span>
            </a>
            <a href="modifier-profil.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                <span>⚙️</span> <span>Paramètres</span>
            </a>
        </nav>

        <div class="mt-auto pt-3 border-top d-none d-md-block">
            <div class="d-flex align-items-center gap-3">
                <img src="<?= $photoMeUrl ?>"
                     alt="Photo de profil" class="avatar avatar-sm object-fit-cover">
                <div>
                    <strong class="d-block small"><?= $prenomMe . ($nomMe ? ' ' . $nomMe : '') ?></strong>
                    <span class="text-muted-custom" style="font-size: 11px;"><?= $roleMe ?></span>
                </div>
            </div>
            <a href="connexion.php" class="btn btn-pink-soft w-100 mt-3 py-2">
                ↪ Déconnexion
            </a>
        </div>
    </aside>

    <!-- CONTENU PRINCIPAL : UN SEUL GROS BLOC -->
    <main class="flex-grow-1 p-3 p-sm-4 p-lg-5">
        <div class="container-xl">

            <div class="card p-4 p-md-5">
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
                    <div class="row g-3">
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

                            $rawPhotoCible = !empty($cible['photo_profil']) ? $cible['photo_profil'] : ($cible['photo_galerie'] ?? null);
                            $photoCibleUrl = htmlspecialchars(resolvePhotoUrl($rawPhotoCible), ENT_QUOTES, 'UTF-8');

                            $estMatch = !empty($cible['est_match']);
                            ?>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 border h-100 d-flex flex-column gap-2" style="background-color: #FFFBFD;">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= $photoCibleUrl ?>"
                                             alt="<?= $prenomCible ?>"
                                             class="avatar flex-shrink-0 object-fit-cover"
                                             style="width: 62px; height: 62px;">

                                        <div class="flex-grow-1 min-w-0">
                                            <div class="d-flex justify-content-between align-items-start gap-2">
                                                <strong class="d-block text-truncate"><?= $titreProfil ?></strong>
                                                <span class="badge rounded-pill px-3 py-1 fw-semibold flex-shrink-0"
                                                      style="background-color: var(--bg-tint); color: var(--pink-dark);">
                                                    <?= $estMatch ? 'PolyMatch 💞' : 'PolyCœur ❤️' ?>
                                                </span>
                                            </div>
                                            <div class="small text-muted-custom"><?= $sousTitre ?></div>
                                        </div>
                                    </div>

                                    <p class="small text-muted-custom mb-0">
                                        <?= $bioAffichage ?>
                                    </p>
                                </div>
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