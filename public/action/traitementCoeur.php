<?php
require_once __DIR__ . '/../includes/verifUtilisateur.php';

// Récupérer et valider les données
$choixBrut = $_POST['choix'] ?? null;
$cibleNum = trim((string) ($_POST['cible'] ?? ''));

if (!in_array($choixBrut, ['0', '1'], true) || $cibleNum === '' || $cibleNum === (string) $_SESSION['numero_etudiant']) {
    header('Location: ../accueil.php');
    exit();
}

$res = (int) $choixBrut;

require_once __DIR__ . '/../includes/bdd.php';

$numEtudiant = (string) $_SESSION['numero_etudiant'];

// Insertion sécurisée de la réponse dans la table interactions (évite les erreurs sur double-clic)
$stmt = mysqli_prepare(
    $bdd,
    "INSERT IGNORE INTO interactions (utilisateur_source, utilisateur_cible, est_polyCoeur) VALUES (?, ?, ?)"
);
if (!$stmt) {
    die('Erreur de préparation SQL : ' . mysqli_error($bdd));
}

mysqli_stmt_bind_param($stmt, 'ssi', $numEtudiant, $cibleNum, $res);

if (!mysqli_stmt_execute($stmt)) {
    die('Erreur lors de l\'insertion dans la table interactions : ' . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
mysqli_close($bdd);

header('Location: ../accueil.php');
exit();
?>
