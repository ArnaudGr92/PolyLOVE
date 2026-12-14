<?php

require_once __DIR__ . './../includes/verifUtilisateur.php';
require_once __DIR__ . "./../includes/bdd.php";

$numSql = mysqli_real_escape_string($bdd, (string) $_SESSION['numero_etudiant']);

//Si c'est un admin ou polyCupidon, on ne modifie pas sont état. 
$requete = "
    UPDATE utilisateurs
    SET role = CASE
        WHEN role IN ('polyadmin', 'polycupidon') THEN role
        ELSE 'polypremium'
    END
    WHERE numero_etudiant = '$numSql'
";

if (!mysqli_query($bdd, $requete)) {
    die("Erreur lors de l'activation de PolyPremium : " . mysqli_error($bdd));
}

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['polyadmin', 'polycupidon'], true)) {
    $_SESSION['role'] = 'polypremium';
}

// Redirection directe vers accueil.php pour découvrir tous les profils
header('Location: ../accueil.php');
exit;