<?php
require_once __DIR__ . '/includes/verifUtilisateur.php';

$num_etudiant = $_SESSION['numero_etudiant'];
$date = $_POST['date_rdv'];
$receveur = $_POST['receveur'];

if (empty($date) || empty($receveur)) {
    header('Location: matchs.php?error=missing_fields');
    exit;
}

require_once __DIR__ . "./../includes/bdd.php";

$sqlInsertRdv = "
    INSERT INTO rendez_vous (utilisateur_proposeur, utilisateur_invite, date_rdv, lieu)
    VALUES ('$num_etudiant', '$receveur', '$date', 'À définir')
";

if (!mysqli_query($bdd, $sqlInsertRdv)) {
    die('Erreur SQL : ' . mysqli_error($bdd));
}

header('Location: ../matchs.php?success=rdv');
exit;
?>