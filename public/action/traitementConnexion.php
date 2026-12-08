<?php
    session_start();
    $num_etudiant = trim($_POST['num_etudiant'] ?? "");
    $password = trim($_POST['password'] ?? "");

    if ($num_etudiant === "" || $password === "") {
        header('Location: ../connexion.php?erreur=champs');
        echo "Champs manquants. Veuillez remplir tous les champs.";
        exit;
    }

    // Connexion à la base de données
    $host = 'db';
    $user = "app_user";
    $pass = "app_password";
    $base = "polymatch";

    $bdd = mysqli_connect($host,$user,$pass,$base);
    if (!$bdd){
        die('Echec de connexion au serveur de base de données:'.mysqli_connect_error().' '.mysqli_connect_errno());
    }

    mysqli_set_charset($bdd, "utf8");

    // Échappement des chaînes
    $numEtudiantSql = mysqli_real_escape_string($bdd, $num_etudiant);
    $passwordSql = mysqli_real_escape_string($bdd, $password);

    $query = "SELECT * FROM utilisateurs WHERE numero_etudiant= '$numEtudiantSql' AND password='$passwordSql'";

    $result = mysqli_query($bdd,$query);

    if ($result === false) {
        die("Erreur SQL : " . htmlspecialchars(mysqli_error($bdd), ENT_QUOTES, "UTF-8"));
    }
    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['numero_etudiant'] = $user['numero_etudiant'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['date_naissance'] = $user['date_naissance'];
        $_SESSION['genre'] = $user['genre'];
        $_SESSION['ecole_id'] = $user['ecole_id'];
        
        header('Location: ../accueil.php');
        exit;  
    } else {
        header('Location: ../connexion.php?erreur=identifiants');
        exit;   
    }
?>