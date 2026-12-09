<?php
    session_start();
    if (!isset($_SESSION['numero_etudiant'])) {
        header('Location: connexion.php');
        exit;
    }
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'polyadmin') {
        header('Location: dashboard.php');
        exit;
    }
    $num_etudiant = $_SESSION['numero_etudiant'];
    $prenom = $_SESSION['prenom'];
    $nom = $_SESSION['nom'];
    $date_naissance = $_SESSION['date_naissance'];
    $genre = $_SESSION['genre'];
    $ecole_id = $_SESSION['ecole_id'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolyLove</title>
</head>
<body>
    <h1>PolyLove</h1>
    <?php 
    
        echo "<p>Bienvenue, $prenom $nom</p>";
        echo "<p>Numéro d'étudiant : $num_etudiant</p>"; 
        echo "<p>Date de naissance : $date_naissance</p>";
        echo "<p>Genre : $genre</p>";
        echo "<p>ID de l'école : $ecole_id</p>";  
    ?>
    <a href="./action/deconnexion.php">Se déconnecter</a>
</body>
</html>