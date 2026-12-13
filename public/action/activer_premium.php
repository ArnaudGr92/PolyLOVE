<?php
session_start();

if (!isset($_SESSION['numero_etudiant'])) {
    header('Location: ../connexion.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../premium.php');
    exit;
}

// Connexion BDD
$host = 'db';
$user = 'app_user';
$pass = 'app_password';
$base = 'polymatch';

$bdd = mysqli_connect($host, $user, $pass, $base);
if (!$bdd) {
    die('Echec de connexion au serveur de base de données: ' . mysqli_connect_error() . ' ' . mysqli_connect_errno());
}

mysqli_set_charset($bdd, 'utf8mb4');

$numSql = mysqli_real_escape_string($bdd, (string) $_SESSION['numero_etudiant']);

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