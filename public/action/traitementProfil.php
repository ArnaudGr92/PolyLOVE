<?php
    session_start();
    if(!isset($_SESSION['numero_etudiant'])) {
    header('Location: ./../connexion.php');
    exit;
    }
    //Récuperer les infos dans le post du form 
    $prenom = trim($_POST['prenom']) ?? "";
    $nom = trim($_POST['nom']) ?? "";
    $bio = trim($_POST['bio']) ?? "";
    $date_naissance = trim($_POST['date_naissance']) ?? "";
    $ville = trim($_POST['ville']) ?? "";
    $ecole_id = trim($_POST['ecole_id']) ?? "";
    $filiere = trim($_POST['filiere']) ?? "";
    $promo = trim($_POST['promo']) ?? "";
    $genre = trim($_POST['genre']) ?? "";
    $genre_recherche = trim($_POST['genre_recherche']) ?? "";

    if($prenom === "" || $nom === "" || $date_naissance === "" || $ecole_id === "" || $genre === ""){
        header('Location: ./../profil.php?erreur=champs');
        exit;
    }


    //Récuperer le numero_etudiant de la session
    $numero_etudiant = $_SESSION['numero_etudiant'];

    //bdd 
    $host = 'db';
    $user = "app_user";
    $pass = "app_password";
    $base = "polymatch";

    $bdd = mysqli_connect($host,$user,$pass,$base);
    if (!$bdd){
        die('Echec de connexion au serveur de base de données:'.mysqli_connect_error().' '.mysqli_connect_errno());
    }

    mysqli_set_charset($bdd, "utf8");

    //escape 
    $prenom = mysqli_real_escape_string($bdd, $prenom);
    $nom = mysqli_real_escape_string($bdd, $nom);
    $bio = mysqli_real_escape_string($bdd, $bio);
    $date_naissance = mysqli_real_escape_string($bdd, $date_naissance);
    $ville = mysqli_real_escape_string($bdd, $ville);
    $ecole_id = mysqli_real_escape_string($bdd, $ecole_id);
    $filiere = mysqli_real_escape_string($bdd, $filiere);
    $promo = mysqli_real_escape_string($bdd, $promo);
    $genre = mysqli_real_escape_string($bdd, $genre);
    $genre_recherche = mysqli_real_escape_string($bdd, $genre_recherche);

    //requete sql
    $query = "UPDATE utilisateurs SET prenom='$prenom', nom='$nom', bio='$bio', date_naissance='$date_naissance', ville='$ville', ecole_id='$ecole_id', filiere='$filiere', promo='$promo', genre='$genre', genre_recherche='$genre_recherche' WHERE numero_etudiant='$numero_etudiant'";

    if(mysqli_query($bdd, $query)){
        header('Location: ./../profil.php?success=profil');
        exit;
    } else {
        header('Location: ./../profil.php?erreur=profil');
        exit;
    }
?>

