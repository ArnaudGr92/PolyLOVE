<?php 

session_start();

if (!isset($_SESSION['numero_etudiant'])) {
    header('Location: connexion.php');
    exit;
}

$num_etudiant = $_SESSION['numero_etudiant'];
$date = $_POST['date_rdv'];
$receveur = $_POST['receveur'];

if (empty($date) || empty($receveur)) {
    header('Location: matchs.php?error=missing_fields');
    exit;
}

$host = 'db';
$user = "app_user";
$pass = "app_password";
$base = "polymatch";

$bdd = mysqli_connect($host, $user, $pass, $base);
if (!$bdd) {
    die('Echec de connexion au serveur de base de données: ' . mysqli_connect_error() . ' ' . mysqli_connect_errno());
}
mysqli_set_charset($bdd, "utf8mb4");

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