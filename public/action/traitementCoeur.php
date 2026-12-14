<?php
require_once __DIR__ . '/includes/verifUtilisateur.php';

//recuperer les données
$res = (int)($_POST['choix'] ?? '');
$cible_num = $_POST['cible'] ?? '';

if ($res == '' || $cible_num == '') {
    header('Location: ./accueil.php');
    exit();
}

require_once __DIR__ . "./../includes/bdd.php";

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
