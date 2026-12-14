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
    mysqli_stmt_bind_param($stmtMatchs, "s", $numeroConnecte);
    mysqli_stmt_execute($stmtMatchs);
    $resMatchs = mysqli_stmt_get_result($stmtMatchs);
    if ($resMatchs) {
        while ($row = mysqli_fetch_assoc($resMatchs)) {
            $matchs[] = $row;
        }
    }
    mysqli_stmt_close($stmtMatchs);
}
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
                <a href="polycoeurs.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2">
                    <span>❤️</span> <span>Mes PolyCœurs</span>
                </a>
                <a href="matchs.php" class="nav-link active d-flex align-items-center gap-2 px-3 py-2">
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

                                $bioMatch = trim((string) ($m['bio'] ?? ''));
                                $bioAffichage = $bioMatch !== '' ? htmlspecialchars($bioMatch, ENT_QUOTES, 'UTF-8') : 'Aucune bio renseignée.';

                                $rawPhotoMatch = !empty($m['photo_profil']) ? $m['photo_profil'] : ($m['photo_galerie'] ?? null);
                                $photoMatchUrl = htmlspecialchars(resolvePhotoUrl($rawPhotoMatch), ENT_QUOTES, 'UTF-8');

                                $dateMatchFormatted = !empty($m['date_match'])
                                    ? date('d/m/Y', strtotime($m['date_match']))
                                    : '';
                                ?>
                                <div class="col-md-6 col-xl-4">
                                    <article class="card text-center h-100 p-4 border" style="background-color: #FFFBFD;">
                                        <img class="avatar mx-auto mb-3 border border-4 border-white shadow-sm object-fit-cover"
                                            style="width: 100px; height: 100px;"
                                            src="<?= $photoMatchUrl ?>"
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