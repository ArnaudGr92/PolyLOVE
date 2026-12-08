## 👥 Rôles et Fonctionnalités

La plateforme repose sur une gestion des accès par rôles (**RBAC**). Chaque statut hérite d'un périmètre fonctionnel précis et de règles métier dédiées.

| Rôle | Statut | Fonctionnalités principales | Règles métier & Restrictions |
| :--- | :--- | :--- | :--- |
| **Visiteur** | Non connecté | • Consultation de la page d'accueil (présentation du réseau Polytech)<br>• **Inscription** (choix de l'école parmi les 16 Polytech, filière, promo)<br>• **Connexion** / Déconnexion / Mot de passe oublié | • Aucun accès au feed, aux profils détaillés ni à la messagerie<br>• Redirection automatique vers la page de connexion sur toute route protégée |
| **PolyLoveur** | Utilisateur standard *(par défaut)* | • **Profil :** édition des infos (bio, genre, recherche, école, filière, promo) et gestion des photos (1 à 5 photos, choix de la photo principale)<br>• **Feed de découverte :** affichage des profils un par un, filtres par campus ou sur tout le réseau Polytech<br>• **Interactions :** envoi d'un **PolyCœur** (Like), d'un **Pass** (Dislike) ou signalement d'un profil<br>• **Matchs & Likes :** notification de **PolyMatch** réciproque, liste des matchs et consultation des *PolyCœurs reçus*<br>• **Messagerie :** chat privé avec ses matchs | • **Quota strict de 5 PolyCœurs par jour** (réinitialisé à minuit)<br>• Photos floutées dans l'onglet *PolyCœurs reçus* tant qu'il n'y a pas de match<br>• Messagerie verrouillée sans match préalable |
| **PolyPremium** | Utilisateur abonné | • **Toutes les fonctionnalités du PolyLoveur**<br>• **PolyCœurs illimités** chaque jour<br>• **Vision claire :** accès sans floutage à la liste complète des personnes ayant envoyé un PolyCœur<br>• **Badge distinctif** affiché sur le profil<br>• Page dédiée à l'activation du statut Premium | • Aucune limite quotidienne de likes<br>• Ne donne pas accès aux outils d'entremetteur ni d'administration |
| **PolyCupidon** | Entremetteur | • **Toutes les fonctionnalités du PolyLoveur**<br>• **Atelier Cupidon :** interface à double colonne pour sélectionner deux profils compatibles et provoquer un match entre eux<br>• **Mot du Cupidon :** envoi d'un message système d'introduction dans le chat des deux utilisateurs matchés<br>• *(Bonus)* Suivi des statistiques de matchs réussis | • Impossible de matcher deux personnes déjà en match ensemble<br>• Impossible de forcer un match si l'un des deux utilisateurs a déjà mis un *Pass* sur l'autre |
| **PolyAdmin** | Administrateur | • **Dashboard Administrateur** sécurisé<br>• **Gestion des comptes :** recherche, consultation, suspension ou suppression définitive d'un profil / d'une photo<br>• **Gestion des rôles :** attribution/retrait des statuts `PolyPremium` et `PolyCupidon`<br>• **Modération :** traitement des profils signalés<br>• *(Bonus)* Tableau de bord analytique (inscrits par école, taux de matchs) | • Compte technique exclu du feed de découverte (invisible pour les utilisateurs)<br>• La suppression d'un compte purge automatiquement toutes ses données liées (photos, likes, matchs, messages) |

### 🌐 Accès en local
* **Site web :** `http://localhost:8080`
* **phpMyAdmin :** `http://localhost:8081`


### 🚀 Lancer et arrêter le projet

| Action | Commande | Détails |
| :--- | :--- | :--- |
| **Premier lancement** | `docker compose up -d --build` | Construit l'image PHP, crée la base de données et exécute `database/*.sql`. |
| **Démarrer le projet** | `docker compose up -d` | Lance les conteneurs en arrière-plan (conserve les données existantes). |
| **Arrêter le projet** | `docker compose down` | Stoppe et supprime les conteneurs **sans effacer** la base de données. |


**Modification de la base de données :**
```bash
  docker compose down -v
  docker compose up -d
  ```

**Fichier racine** : 
http://localhost:8080/index.html