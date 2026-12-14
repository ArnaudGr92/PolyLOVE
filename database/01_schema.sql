SET NAMES utf8mb4;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS interactions;
DROP TABLE IF EXISTS utilisateur_interets;
DROP TABLE IF EXISTS photos;
DROP TABLE IF EXISTS interets;
DROP TABLE IF EXISTS utilisateurs;
DROP TABLE IF EXISTS ecoles;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE ecoles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    ville VARCHAR(100) NOT NULL,
    logo VARCHAR(255) NULL DEFAULT 'img/ecoles/default-polytech.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE utilisateurs (
    numero_etudiant VARCHAR(20) PRIMARY KEY,
    password VARCHAR(50) NOT NULL,
    prenom VARCHAR(80) NOT NULL,
    nom VARCHAR(80) NOT NULL,
    date_naissance DATE NOT NULL,
    genre ENUM('homme', 'femme') NOT NULL,
    genre_recherche ENUM('homme', 'femme', 'tous'),
    bio TEXT NULL,
    ville VARCHAR(100) NULL,
    ecole_id INT UNSIGNED NOT NULL,
    filiere VARCHAR(100) NULL,
    photo_profil VARCHAR(255), 
    promo ENUM('PeiP1', 'PeiP2', 'ET3', 'ET4', 'ET5', 'APP3', 'APP4', 'APP5', 'Alumni', 'Non renseignée') NOT NULL DEFAULT 'Non renseignée',
    role ENUM('polyloveur', 'polypremium', 'polycupidon', 'polyadmin') NOT NULL DEFAULT 'polyloveur',
    est_complet BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_utilisateur_ecole FOREIGN KEY (ecole_id) REFERENCES ecoles(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE photos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_numero VARCHAR(20) NOT NULL,
    chemin_fichier VARCHAR(255) NOT NULL,
    est_principale BOOLEAN NOT NULL DEFAULT FALSE,
    ordre TINYINT UNSIGNED NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_photo_utilisateur FOREIGN KEY (utilisateur_numero) REFERENCES utilisateurs(numero_etudiant) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE interets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    intitule VARCHAR(100) NOT NULL UNIQUE,
    icone VARCHAR(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE utilisateur_interets (
    utilisateur_numero VARCHAR(20) NOT NULL,
    interet_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (utilisateur_numero, interet_id),
    CONSTRAINT fk_ui_utilisateur 
        FOREIGN KEY (utilisateur_numero) REFERENCES utilisateurs(numero_etudiant) ON DELETE CASCADE,
    CONSTRAINT fk_ui_interet 
        FOREIGN KEY (interet_id) REFERENCES interets(id) ON DELETE CASCADE
)   ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE interactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_source VARCHAR(20) NOT NULL,
    utilisateur_cible VARCHAR(20) NOT NULL,
    est_polyCoeur BOOLEAN, 
    compatibilite TINYINT UNSIGNED NULL DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Empêche un utilisateur d'évaluer deux fois la même personne
    UNIQUE KEY unique_interaction (utilisateur_source, utilisateur_cible),

    CONSTRAINT fk_inter_source FOREIGN KEY (utilisateur_source)
        REFERENCES utilisateurs(numero_etudiant) ON DELETE CASCADE,
    CONSTRAINT fk_inter_cible FOREIGN KEY (utilisateur_cible)
        REFERENCES utilisateurs(numero_etudiant) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE rendez_vous (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_proposeur VARCHAR(20) NOT NULL,
    utilisateur_invite VARCHAR(20) NOT NULL,
    date_rdv DATETIME NOT NULL,
    lieu VARCHAR(150) NOT NULL,
    message TEXT NULL,
    statut ENUM('en_attente', 'accepte', 'refuse', 'annule') NOT NULL DEFAULT 'en_attente',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_rdv_proposeur FOREIGN KEY (utilisateur_proposeur)
        REFERENCES utilisateurs(numero_etudiant) ON DELETE CASCADE,
    CONSTRAINT fk_rdv_invite FOREIGN KEY (utilisateur_invite)
        REFERENCES utilisateurs(numero_etudiant) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;