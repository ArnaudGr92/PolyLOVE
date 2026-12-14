<?php

require_once __DIR__ . './../includes/verifUtilisateur.php';
require_once __DIR__ . "./../includes/bdd.php";

$numSql = mysqli_real_escape_string($bdd, (string) $_SESSION['numero_etudiant']);

$formule = $_POST['formule'] ?? '';

if (!in_array($formule, ['mensuel', 'semestre'], true)) {
    header('Location: ../premium.php');
    exit;
}

//Si c'est un admin ou polyCupidon, on ne modifie pas sont état. 
$requete = "
    UPDATE utilisateurs
    SET role = CASE
        WHEN role IN ('polyadmin', 'polycupidon') THEN role
        ELSE '20260005'
    END
    WHERE numero_etudiant = '$numSql'
";

if (!mysqli_query($bdd, $requete)) {
    die("Erreur lors de l'activation de PolyPremium : " . mysqli_error($bdd));
}

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['polyadmin', 'polycupidon'], true)) {
    $_SESSION['role'] = 'polypremium';
}

$_SESSION['role'] = 'polypremium';
header('Location: ../accueil.php');
exit;