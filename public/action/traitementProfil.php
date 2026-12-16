<?php
require_once __DIR__ . '/../includes/verifUtilisateur.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./../profil.php');
    exit;
}

// Récupérer les infos dans le post du form
$prenomRaw        = trim($_POST['prenom'] ?? "");
$nomRaw           = trim($_POST['nom'] ?? "");
$prenom           = $prenomRaw;
$nom              = $nomRaw;
$bio              = trim($_POST['bio'] ?? "");
$date_naissance   = trim($_POST['date_naissance'] ?? "");
$ville            = trim($_POST['ville'] ?? "");
$ecole_id         = trim($_POST['ecole_id'] ?? "");
$filiere          = trim($_POST['filiere'] ?? "");
$promo            = trim($_POST['promo'] ?? "");
$genre            = strtolower(trim($_POST['genre'] ?? ""));
$genre_recherche  = strtolower(trim($_POST['genre_recherche'] ?? ""));
$interetsChoisis  = $_POST['interets'] ?? [];

if ($prenom === "" || $nom === "" || $date_naissance === "" || $ecole_id === "" || !in_array($genre, ['homme', 'femme'], true)) {
    header('Location: ./../profil.php?erreur=champs');
    exit;
}

if (!in_array($genre_recherche, ['homme', 'femme', 'tous'], true)) {
    $genre_recherche = 'tous';
}

$isComplet = true;

if ($prenom === "" || $nom === "" || $date_naissance === "" || $ecole_id === "" || $genre === "" || $ville === "" || $filiere === "" || $promo === "" || $genre_recherche === "" || empty($interetsChoisis) || $bio === "") {
    $isComplet = false;
}

require_once __DIR__ . '/../includes/bdd.php';

$nouveauNom = null;
$photoUploadDemandee = isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE;
if ($photoUploadDemandee) {
    $formatsAutorises = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK || $_FILES['photo']['size'] > 2 * 1024 * 1024) {
        mysqli_close($bdd);
        header('Location: ./../profil.php?erreur=photo');
        exit;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($_FILES['photo']['tmp_name']);
    if (!isset($formatsAutorises[$mimeType])) {
        mysqli_close($bdd);
        header('Location: ./../profil.php?erreur=photo');
        exit;
    }
    $extension = $formatsAutorises[$mimeType];
}

try {
    // Escape
    $numero_etudiant = mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']);
    $prenom          = mysqli_real_escape_string($bdd, $prenom);
    $nom             = mysqli_real_escape_string($bdd, $nom);
    $bio             = mysqli_real_escape_string($bdd, $bio);
    $date_naissance  = mysqli_real_escape_string($bdd, $date_naissance);
    $ville           = mysqli_real_escape_string($bdd, $ville);
    $ecole_id        = (int) $ecole_id;
    $filiere         = mysqli_real_escape_string($bdd, $filiere);
    $promo           = mysqli_real_escape_string($bdd, $promo);
    $genre           = mysqli_real_escape_string($bdd, $genre);
    $genre_recherche = mysqli_real_escape_string($bdd, $genre_recherche);

    // Début de la transaction
    mysqli_begin_transaction($bdd);

    // 1. Mise à jour du profil
    $query = "UPDATE utilisateurs 
              SET prenom='$prenom', nom='$nom', bio='$bio', date_naissance='$date_naissance', 
                  ville='$ville', ecole_id=$ecole_id, filiere='$filiere', promo='$promo', 
                  genre='$genre', genre_recherche='$genre_recherche', est_complet = " . ($isComplet ? '1' : '0') . "
              WHERE numero_etudiant='$numero_etudiant'";
    
              mysqli_query($bdd, $query);

    // 2. Suppression des anciens centres d'intérêt
    $query_delete = "DELETE FROM utilisateur_interets WHERE utilisateur_numero = '$numero_etudiant'";
    mysqli_query($bdd, $query_delete);

    // 3. Insertion des nouveaux centres d'intérêt
    if (!empty($interetsChoisis) && is_array($interetsChoisis)) {
        foreach ($interetsChoisis as $interet_id) {
            $id_clean = (int) $interet_id;
            if ($id_clean > 0) {
                $query_insert = "INSERT IGNORE INTO utilisateur_interets (utilisateur_numero, interet_id) VALUES ('$numero_etudiant', $id_clean)";
                mysqli_query($bdd, $query_insert);
            }
        }
    }

    if ($photoUploadDemandee) {
        $dossier = __DIR__ . '/../uploads/profils/';
        if (!is_dir($dossier)) {
            mkdir($dossier, 0775, true);
        }

        $numSql = mysqli_real_escape_string($bdd, $_SESSION['numero_etudiant']);

        // Récupérer l'ancienne photo pour la supprimer après remplacement
        $resAncienne = mysqli_query($bdd, "SELECT photo_profil FROM utilisateurs WHERE numero_etudiant = '$numSql'");
        $anciennePhoto = mysqli_fetch_assoc($resAncienne)['photo_profil'] ?? null;

        $nouveauNom = $_SESSION['numero_etudiant'] . '_' . uniqid() . '.' . $extension;
        $destination = $dossier . $nouveauNom;

        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
            throw new RuntimeException("Impossible d'enregistrer la photo.");
        }

        $nomSql = mysqli_real_escape_string($bdd, $nouveauNom);
        $query_photo = "UPDATE utilisateurs SET photo_profil = '$nomSql' WHERE numero_etudiant = '$numSql'";

        if (mysqli_query($bdd, $query_photo)) {
            if (!empty($anciennePhoto)) {
                $cheminAncien = $dossier . basename($anciennePhoto);
                if (is_file($cheminAncien)) {
                    unlink($cheminAncien);
                }
            }
        }
    }

    // Validation définitive en base
    mysqli_commit($bdd);
    mysqli_close($bdd);

    $_SESSION['prenom'] = $prenomRaw;
    $_SESSION['nom'] = $nomRaw;
    $_SESSION['est_complet'] = $isComplet;
    if ($nouveauNom !== null) {
        $_SESSION['path_img'] = '/uploads/profils/' . $nouveauNom;
    }

    header('Location: ./../profil.php?success=profil');
    exit;
} catch (Throwable $e) {
    if ($bdd instanceof mysqli) {
        try {
            mysqli_rollback($bdd);
        } catch (Throwable $rollbackError) {
            // Ignoré si l'erreur a eu lieu avant le début de la transaction
        }
        mysqli_close($bdd);
    }

    header('Location: ./../profil.php?erreur=profil');
    exit;
}
