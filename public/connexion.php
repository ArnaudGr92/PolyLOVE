<?php
session_start();

$erreurs = [];
$numEtudiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numEtudiant = trim($_POST['num_etudiant'] ?? '');
    $password    = $_POST['password'] ?? '';

    if ($numEtudiant === '' || !ctype_digit($numEtudiant)) {
        $erreurs[] = "Veuillez saisir un numéro étudiant valide.";
    }
    if ($password === '') {
        $erreurs[] = "Veuillez saisir votre mot de passe.";
    }

    if (empty($erreurs)) {
        // Ici, tu vérifieras l'utilisateur en base de données (PDO + password_verify($password, $user['password_hash']))
        $_SESSION['user'] = [
            'num_etudiant' => $numEtudiant,
        ];

        header('Location: feed.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - PolyL♥VE</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <form class="card w-100 p-4 p-sm-5"
          style="max-width: 450px;"
          method="POST"
          action="">

        <!-- EN-TÊTE -->
        <div class="text-center mb-4">
            <a class="d-inline-flex align-items-center justify-content-center" href="index.php">
                <img src="images/logo.png" alt="Logo PolyLOVE" width="170">
            </a>

            <h1 class="h2 fw-bolder mt-4 mb-1">Bienvenue ! ♥</h1>
            <p class="text-muted-custom small mb-0">
                Connecte-toi à ton espace PolyL♥VE.
            </p>
        </div>

        <!-- MESSAGES D'ERREUR -->
        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-danger py-2 small" role="alert">
                <ul class="mb-0 ps-3">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- NUMÉRO ÉTUDIANT -->
        <div class="mb-3">
            <label for="num_etudiant" class="form-label fw-semibold small">
                Numéro étudiant
            </label>
            <input
                type="text"
                class="form-control"
                id="num_etudiant"
                name="num_etudiant"
                placeholder="23456789"
                inputmode="numeric"
                autocomplete="username"
                value="<?= htmlspecialchars($numEtudiant, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>

        <!-- MOT DE PASSE -->
        <div class="mb-2">
            <label for="password" class="form-label fw-semibold small">
                Mot de passe
            </label>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Ton mot de passe"
                autocomplete="current-password"
                required
            >
        </div>

        <!-- MOT DE PASSE OUBLIÉ -->
        <div class="text-end mb-4">
            <a href="#" class="text-pink small fw-semibold">
                Mot de passe oublié ?
            </a>
        </div>

        <!-- CONNEXION -->
        <button type="submit" class="btn btn-pink w-100 py-2">
            Se connecter ♥
        </button>

        <!-- INSCRIPTION -->
        <p class="text-center mt-4 mb-0 small text-muted-custom">
            Pas encore de compte ?
            <a href="inscription.php" class="text-pink fw-bold">
                Inscris-toi !
            </a>
        </p>

        <!-- RETOUR -->
        <p class="text-center mt-3 mb-0">
            <a href="index.php" class="text-muted-custom small">
                ← Retour à l'accueil
            </a>
        </p>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>