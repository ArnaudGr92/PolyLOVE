# PolyCœur (PolyL♥VE)

## Sommaire
- [Auteurs](#auteurs)
- [Langages utilisés](#langages-utilisés)
- [Technologies utilisées](#technologies-utilisées)
- [Lancement du projet](#lancement-du-projet)
- [Arborescence du projet](#arborescence-du-projet)

---

## Auteurs
- **Projet :** PolyCœur (PolyL♥VE)
- **Créé par :** Arnaud Grandchamp et Ines Stitou
- **Date :** Décembre 2026

---

## Langages utilisés
- **PHP** 
- **SQL**
- **HTML**
- **CSS**
- **JavaScript**

---

## Technologies utilisées
- **Docker & Docker Compose** (conteneurisation de l'application)
- **MySQL** (système de gestion de base de données relationnelle, via `mysqli`)
- **Apache** (serveur web)
- **Bootstrap 5** (framework CSS responsive)

---

## Lancement du projet

1. **Se placer à la racine du projet :**
   ```bash
   cd PolyLOVE
   ```

2. **Démarrer les conteneurs Docker :**
   ```bash
   docker compose up
   ```

3. **Réinitialiser ou redémarrer la base de données** (utile après une modification des fichiers `.sql`) :
   ```bash
   docker compose down -v
   docker compose up
   ```

---

## Arborescence du projet

```text
PolyLOVE/
├── database/
│   ├── 01_schema.sql
│   └── 02_seed.sql
├── public/
│   ├── action/
│   │   ├── deconnexion.php
│   │   ├── traitementCoeur.php
│   │   ├── traitementConnexion.php
│   │   ├── traitementInscription.php
│   │   ├── traitementProfil.php
│   │   ├── traitementRdv.php
│   │   └── traitementRole.php
│   ├── admin/
│   │   ├── admin.php
│   │   ├── dashboard.php
│   │   └── utilisateurs.php
│   ├── css/
│   ├── images/
│   │   ├── anonymous_user.png
│   │   ├── cr7.jpg
│   │   ├── logo.png
│   │   └── rezo.png
│   ├── includes/
│   │   ├── bdd.php
│   │   ├── fonction.php
│   │   ├── sidebar.php
│   │   └── verifUtilisateur.php
│   ├── js/
│   │   ├── interet.js
│   │   └── premium.js
│   ├── uploads/
│   ├── accueil.php
│   ├── connexion.php
│   ├── index.html
│   ├── inscription.php
│   ├── matchs.php
│   ├── modifier-profil.php
│   ├── polycoeurs.php
│   ├── polyRdv.php
│   ├── premium.php
│   └── profil.php
├── docker-compose.yml
├── Dockerfile
└── README.md
```