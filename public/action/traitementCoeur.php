<?php
session_start();
if (!isset($_SESSION['numero_etudiant'])) {
    header('Location: ./connexion.php');
    exit();
}

//recuperer les données
$res = (int)($_POST['choix'] ?? '');
$cible_num = $_POST['cible'] ?? '';

if ($res == '' || $cible_num == '') {
    header('Location: ./accueil.php');
    exit();
}

//BDD connexion
$host = 'db';
$user = 'app_user';
$pass = 'app_password';
$base = 'polymatch';

$bdd = mysqli_connect($host, $user, $pass, $base);
if (!$bdd) {
    die('Echec de connexion au serveur de base de données: ' . mysqli_connect_error() . ' ' . mysqli_connect_errno());
}

mysqli_set_charset($bdd, 'utf8mb4');

$numSql = mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']);

//Insertion de la reponse dans la table interactions
$requete = "INSERT INTO interactions (utilisateur_source, utilisateur_cible, est_polyCoeur) VALUES ('$numSql', '$cible_num', $res)";
//erreur
if (!mysqli_query($bdd, $requete)) {
    die('Erreur lors de l\'insertion dans la table interactions: ' . mysqli_error($bdd));
}
header('Location: ../accueil.php');
exit();
?>
