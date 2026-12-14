<?php
// Détection automatique du nom du fichier actuel (ex: "polyRdv.php")
$pageActuelle = basename($_SERVER['PHP_SELF']);

// Récupération sécurisée des infos utilisateur depuis la session
$sidebarPrenom = htmlspecialchars($_SESSION['prenom'] ?? 'Utilisateur', ENT_QUOTES, 'UTF-8');
$sidebarNom    = htmlspecialchars($_SESSION['nom'] ?? '', ENT_QUOTES, 'UTF-8');
$sidebarRole   = htmlspecialchars($_SESSION['role'] ?? 'polyloveur', ENT_QUOTES, 'UTF-8');

$sidebarPhoto = $_SESSION['path_img'] ?? 'images/anonymous_user.png';
$sidebarPhoto = htmlspecialchars($sidebarPhoto, ENT_QUOTES, 'UTF-8');
?>

<style>
    @media (min-width: 768px) {
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            align-self: flex-start;
            overflow-y: auto;
        }
    }
</style>

<!-- BARRE LATÉRALE -->
<aside class="sidebar d-flex flex-column p-3 p-md-4">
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
        <a href="accueil.php" class="<?= $pageActuelle === 'accueil.php' ? 'active ' : '' ?>nav-link d-flex align-items-center gap-2 px-3 py-2">
            <span>🏠</span> <span>Accueil</span>
        </a>
        <a href="polycoeurs.php" class="<?= $pageActuelle === 'polycoeurs.php' ? 'active ' : '' ?>nav-link d-flex align-items-center gap-2 px-3 py-2">
            <span>❤️</span> <span>PolyCœurs</span>
        </a>
        <a href="matchs.php" class="<?= $pageActuelle === 'matchs.php' ? 'active ' : '' ?>nav-link d-flex align-items-center gap-2 px-3 py-2">
            <span>💞</span> <span>PolyMatchs</span>
        </a>
        <a href="polyRdv.php" class="<?= $pageActuelle === 'polyRdv.php' ? 'active ' : '' ?>nav-link d-flex align-items-center gap-2 px-3 py-2">
            <span>💬</span> <span>PolyRDV</span>
        </a>
    </nav>

    <p class="text-uppercase fw-bold text-muted-custom small px-2 mb-2 d-none d-md-block" style="letter-spacing: 1px;">
        Mon espace
    </p>

    <nav class="nav flex-column gap-1 d-none d-md-flex">
        <a href="profil.php" class="<?= $pageActuelle === 'profil.php' || $pageActuelle === 'modifier-profil.php' ? 'active ' : '' ?>nav-link d-flex align-items-center gap-2 px-3 py-2">
            <span>👤</span> <span>Mon profil</span>
        </a>
        <a href="premium.php" class="<?= $pageActuelle === 'premium.php' ? 'active ' : '' ?>nav-link d-flex align-items-center gap-2 px-3 py-2">
            <span>💎</span> <span>PolyPremium</span>
        </a>
    </nav>

    <div class="mt-4 pt-3 border-top d-none d-md-block">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= $sidebarPhoto ?>"
                 alt="Photo de profil" class="avatar avatar-sm object-fit-cover">
            <div>
                <strong class="d-block small"><?= $sidebarPrenom . ($sidebarNom ? ' ' . $sidebarNom : '') ?></strong>
                <span class="text-muted-custom" style="font-size: 11px;"><?= $sidebarRole ?></span>
            </div>
        </div>
        <a href="action/deconnexion.php" class="btn btn-pink-soft w-100 mt-3 py-2">
            ↪ Déconnexion
        </a>
    </div>
</aside>