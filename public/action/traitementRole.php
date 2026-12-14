<?php

require_once __DIR__ . '/../includes/verifUtilisateur.php';
require_once __DIR__ . '/../includes/bdd.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../premium.php');
    exit;
}

$formule = $_POST['formule'] ?? '';

if (!in_array($formule, ['mensuel', 'semestre'], true)) {
    header('Location: ../premium.php');
    exit;
}

$numEtudiant = (string) $_SESSION['numero_etudiant'];

// Si c'est un admin ou polycupidon, on ne modifie pas son état
$sql = "
    UPDATE utilisateurs
    SET role = CASE
        WHEN role IN ('polyadmin', 'polycupidon') THEN role
        ELSE 'polypremium'
    END
    WHERE numero_etudiant = ?
";

$stmt = mysqli_prepare($bdd, $sql);
if (!$stmt) {
    die("Erreur de préparation SQL : " . mysqli_error($bdd));
}

mysqli_stmt_bind_param($stmt, 's', $numEtudiant);

if (!mysqli_stmt_execute($stmt)) {
    die("Erreur lors de l'activation de PolyPremium : " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
mysqli_close($bdd);

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['polyadmin', 'polycupidon'], true)) {
    $_SESSION['role'] = 'polypremium';
}

header('Location: ../accueil.php');
exit;