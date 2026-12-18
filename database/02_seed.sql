SET NAMES utf8mb4;

INSERT INTO ecoles (nom, ville, logo) VALUES
('Polytech Angers', 'Angers', 'img/ecoles/angers.png'),
('Polytech Annecy-Chambéry', 'Annecy', 'img/ecoles/annecy-chambery.png'),
('Polytech Clermont', 'Clermont-Ferrand', 'img/ecoles/clermont.png'),
('Polytech Dijon', 'Dijon', 'img/ecoles/dijon.png'),
('Polytech Grenoble', 'Grenoble', 'img/ecoles/grenoble.png'),
('Polytech Lille', 'Lille', 'img/ecoles/lille.png'),
('Polytech Lyon', 'Lyon', 'img/ecoles/lyon.png'),
('Polytech Marseille', 'Marseille', 'img/ecoles/marseille.png'),
('Polytech Montpellier', 'Montpellier', 'img/ecoles/montpellier.png'),
('Polytech Nancy', 'Nancy', 'img/ecoles/nancy.png'),
('Polytech Nantes', 'Nantes', 'img/ecoles/nantes.png'),
('Polytech Nice Sophia', 'Sophia Antipolis', 'img/ecoles/nice-sophia.png'),
('Polytech Orléans', 'Orléans', 'img/ecoles/orleans.png'),
('Polytech Paris-Saclay', 'Orsay', 'img/ecoles/paris-saclay.png'),
('Polytech Sorbonne', 'Paris', 'img/ecoles/sorbonne.png'),
('Polytech Tours', 'Tours', 'img/ecoles/tours.png');

INSERT INTO utilisateurs (numero_etudiant, password, prenom, nom, date_naissance, genre, ecole_id, role) VALUES
('123456789', 'admin123', 'Arnaud', 'Admin', '2006-03-13', 'homme', 14, 'polyadmin');




INSERT INTO interets (intitule, icone) VALUES
-- Sports & Activités
('Football', '⚽'),
('Sport & Muscu', '🏋️'),
('Course à pied', '🏃'),
('Randonnée', '🥾'),
('Escalade', '🧗'),
('Sports de glisse', '🏂'),

-- Culture, Médias & Geek
('Cinéma & Séries', '🍿'),
('Musique', '🎵'),
('Concerts & Festivals', '🎤'),
('Jeux vidéo', '🎮'),
('Tech & Code', '💻'),
('Lecture', '📚'),
('Photographie', '📸'),
('Dessin & Art', '🎨'),

-- Lifestyle & Sorties
('Voyages', '✈️'),
('Cuisine', '🍳'),
('Gastronomie', '🍕'),
('Soirées étudiantes', '🍻'),
('Jeux de société', '🎲'),
('Café & Brunch', '☕'),

-- Valeurs & Personnalité
('Écologie', '🌱'),
('Bénévolat', '🤝'),
('Animaux', '🐶'),
('Humour & Second degré', '😂');

-- COMPTE ARNAUD

INSERT INTO utilisateurs (
    numero_etudiant, password, prenom, nom, date_naissance,
    genre, genre_recherche, bio, ville, ecole_id,
    filiere, photo_profil, promo, role, est_complet
) VALUES (
    '12345678', 'arnaudgrand', 'Arnaud', 'Grandchamp', '2006-03-13',
    'homme', 'femme',
    'Étudiant en informatique à Polytech Paris-Saclay',
    'Antony', 14, 'Informatique', NULL, 'ET3', 'polyloveur', TRUE
);

-- Centres d'intérêt associés à ton compte
INSERT IGNORE INTO utilisateur_interets (utilisateur_numero, interet_id) VALUES
('12345678', 1),  -- Football
('12345678', 2),  -- Sport & Muscu
('12345678', 11), -- Tech & Code
('12345678', 15); -- Voyages


-- Utilisateur fictif : 

INSERT INTO utilisateurs (
    numero_etudiant, password, prenom, nom, date_naissance,
    genre, genre_recherche, bio, ville, ecole_id,
    filiere, photo_profil, promo, role, est_complet
) VALUES
(
    '20260001', 'test1234', 'Camille', 'Laurent', '2005-04-12',
    'femme', 'homme',
    'Étudiante en informatique à Saclay, fan de rando et de café filtre. Toujours partante pour un ciné ou un verre après les cours.',
    'Orsay', 14, 'Informatique', NULL, 'ET3', 'polyloveur', TRUE
),
(
    '20260002', 'test1234', 'Lucas', 'Moreau', '2004-09-23',
    'homme', 'femme',
    'Entre deux TP de mécanique et les soirées BDE, je cherche quelqu''un pour tester toutes les pizzerias de Lyon.',
    'Villeurbanne', 7, 'Mécanique', NULL, 'ET4', 'polypremium', TRUE
),
(
    '20260003', 'test1234', 'Inès', 'Benali', '2006-01-18',
    'femme', 'tous',
    'En alternance cette année ! J''aime les expos, le badminton et les week-ends improvisés au bord de la mer.',
    'Montpellier', 9, 'Biotechnologies', NULL, 'APP3', 'polyloveur', TRUE
),
(
    '20260004', 'test1234', 'Thomas', 'Dubois', '2006-11-05',
    'homme', 'femme',
    'PeiP2 motivé mais souvent à la bourre. Fan de basket, de jeux vidéo et de séries SF.',
    'Nantes', 11, 'Parcours préparatoire', NULL, 'PeiP2', 'polyloveur', TRUE
),
(
    '20260005', 'test1234', 'Chloé', 'Mercier', '2004-07-30',
    'femme', 'homme',
    'Team escalade le mardi, soirée jeux de société le jeudi. À la recherche de belles rencontres sur le réseau Polytech.',
    'Grenoble', 5, 'Matériaux', NULL, 'ET4', 'polycupidon', TRUE
),
(
    '20260006', 'test1234', 'Maxime', 'Lefevre', '2003-12-14',
    'homme', 'tous',
    'Amoureux de montagne et de ski l''hiver, de surf l''été. Toujours de bonne humeur !',
    'Annecy', 2, 'Environnement Bâtiment Énergie', NULL, 'ET5', 'polyloveur', TRUE
),
(
    '20260007', 'test1234', 'Léa', 'Garnier', '2005-08-19',
    'femme', 'femme',
    'Lectrice compulsive, joueuse de tennis le week-end et grande fan de pâtisserie.',
    'Paris', 15, 'Robotique', NULL, 'ET3', 'polyloveur', TRUE
),
(
    '20260008', 'test1234', 'Hugo', 'Roux', '2005-02-27',
    'homme', 'homme',
    'Développeur web le jour, guitariste amateur le soir. Dispo pour refaire le monde autour d''un café.',
    'Lille', 6, 'Génie Informatique et Statistique', NULL, 'ET3', 'polypremium', TRUE
),
(
    '20260009', 'test1234', 'Manon', 'Petit', '2007-03-09',
    'femme', 'homme',
    'Passionnée de danse, de voyages et de bons petits plats. Nouvelle sur la ville, je veux découvrir les meilleures adresses !',
    'Tours', 16, 'Parcours préparatoire', NULL, 'PeiP1', 'polyloveur', TRUE
),
(
    '20260010', 'test1234', 'Nathan', 'Fournier', '2004-05-16',
    'homme', 'femme',
    'Futur ingénieur en génie civil. J''adore voyager en van, la photo argentique et les concerts.',
    'Clermont-Ferrand', 3, 'Génie Civil', NULL, 'APP4', 'polyloveur', TRUE
),
(
    '20260011', 'test1234', 'Sarah', 'Chevalier', '2005-10-02',
    'femme', 'tous',
    'Toujours partante pour un footing au parc, un festival ou une soirée chill devant un bon film.',
    'Antibes', 12, 'Électronique', NULL, 'ET3', 'polyloveur', TRUE
),
(
    '20260012', 'test1234', 'Antoine', 'Girard', '2002-06-21',
    'homme', 'femme',
    'Ancien de Polytech maintenant en poste, toujours ravi d''échanger avec les étudiants du réseau.',
    'Massy', 14, 'Photonique', NULL, 'Alumni', 'polyloveur', TRUE
);

INSERT IGNORE INTO utilisateur_interets (utilisateur_numero, interet_id) VALUES
('20260001', 1), ('20260001', 3), ('20260001', 5), ('20260001', 8),
('20260002', 2), ('20260002', 4), ('20260002', 7),
('20260003', 1), ('20260003', 6), ('20260003', 9), ('20260003', 10),
('20260004', 2), ('20260004', 5), ('20260004', 6),
('20260005', 3), ('20260005', 4), ('20260005', 8), ('20260005', 10),
('20260006', 1), ('20260006', 2), ('20260006', 7),
('20260007', 4), ('20260007', 5), ('20260007', 9),
('20260008', 3), ('20260008', 6), ('20260008', 8), ('20260008', 10),
('20260009', 1), ('20260009', 4), ('20260009', 7), ('20260009', 9),
('20260010', 2), ('20260010', 3), ('20260010', 5),
('20260011', 1), ('20260011', 6), ('20260011', 8),
('20260012', 2), ('20260012', 5), ('20260012', 7), ('20260012', 10);







INSERT INTO utilisateurs (
    numero_etudiant, password, prenom, nom, date_naissance,
    genre, genre_recherche, bio, ville, ecole_id,
    filiere, photo_profil, promo, role, est_complet
) VALUES
(
    '20260013', 'test1234', 'Clara', 'Rousseau', '2005-06-14',
    'femme', 'homme',
    'Passionnée de pâtisserie et de balades en forêt, toujours partante pour un brunch le dimanche.',
    'Orsay', 14, 'Matériaux', NULL, 'ET3', 'polyloveur', TRUE
),
(
    '20260014', 'test1234', 'Julien', 'Bernard', '2004-11-28',
    'homme', 'femme',
    'Supporter de l''OM, fan de foot et de bonnes adresses food sur le Vieux-Port.',
    'Marseille', 8, 'Génie Industriel', NULL, 'ET4', 'polyloveur', TRUE
),
(
    '20260015', 'test1234', 'Zoé', 'Martin', '2006-02-09',
    'femme', 'homme',
    'Entre les cours de bio et mes séances d''escalade, j''adore prendre des photos argentiques.',
    'Angers', 1, 'Génie Biologique et Santé', NULL, 'PeiP2', 'polypremium', TRUE
),
(
    '20260016', 'test1234', 'Romain', 'Durand', '2003-08-03',
    'homme', 'tous',
    'Codeur nocturne, fan de jeux de société et toujours prêt pour un tournoi Mario Kart.',
    'Dijon', 4, 'Informatique et Électronique', NULL, 'ET5', 'polyloveur', TRUE
),
(
    '20260017', 'test1234', 'Emma', 'Blanc', '2005-12-21',
    'femme', 'tous',
    'En alternance à Nancy ! J''aime les festivals, les expos et tester tous les cafés de la ville.',
    'Nancy', 10, 'Management Opérationnel', NULL, 'APP3', 'polyloveur', TRUE
),
(
    '20260018', 'test1234', 'Théo', 'Leroy', '2006-04-17',
    'homme', 'femme',
    'Amateur de trail et de snowboard, je cherche quelqu''un pour partager des week-ends sportifs.',
    'Orléans', 13, 'Technologies pour l''Énergie', NULL, 'PeiP2', 'polyloveur', TRUE
),
(
    '20260019', 'test1234', 'Juliette', 'Simon', '2004-03-30',
    'femme', 'homme',
    'Développeuse full-stack à Lyon, fan de voyages improvisés et de cuisine italienne.',
    'Lyon', 7, 'Informatique', NULL, 'ET4', 'polycupidon', TRUE
),
(
    '20260020', 'test1234', 'Maxime', 'Garcia', '2005-09-11',
    'homme', 'homme',
    'Grand amateur de romans policiers, de musique indie et de bons petits plats maison.',
    'Paris', 15, 'Agroalimentaire', NULL, 'ET3', 'polyloveur', TRUE
),
(
    '20260021', 'test1234', 'Lina', 'Messaoudi', '2007-01-25',
    'femme', 'homme',
    'Fraîchement arrivée en PeiP1 à Saclay, j''adore les soirées étudiantes, les concerts et les chiens.',
    'Palaiseau', 14, 'Parcours préparatoire', NULL, 'PeiP1', 'polyloveur', TRUE
),
(
    '20260022', 'test1234', 'Arthur', 'Vincent', '2003-05-07',
    'homme', 'femme',
    'Alternant en dernière année, fan de foot, de running et de road-trips en Europe.',
    'Nantes', 11, 'Génie Électrique', NULL, 'APP5', 'polypremium', TRUE
),
(
    '20260023', 'test1234', 'Océane', 'Muller', '2005-07-15',
    'femme', 'femme',
    'Passionnée de montagne, de photo nature et engagée dans plusieurs assos étudiantes.',
    'Grenoble', 5, 'Prévention des Risques', NULL, 'ET3', 'polyloveur', TRUE
),
(
    '20260024', 'test1234', 'Gabriel', 'Faure', '2002-10-19',
    'homme', 'tous',
    'Diplômé de Montpellier, toujours dans le coin pour du ski l''hiver et des soirées jeux.',
    'Montpellier', 9, 'Eau et Génie Civil', NULL, 'Alumni', 'polyloveur', TRUE
);


INSERT IGNORE INTO utilisateur_interets (utilisateur_numero, interet_id) VALUES
('20260013', 4), ('20260013', 12), ('20260013', 16), ('20260013', 20), ('20260013', 23),
('20260014', 1), ('20260014', 2), ('20260014', 17), ('20260014', 18),
('20260015', 5), ('20260015', 8), ('20260015', 13), ('20260015', 21),
('20260016', 10), ('20260016', 11), ('20260016', 19), ('20260016', 24),
('20260017', 9), ('20260017', 14), ('20260017', 15), ('20260017', 20), ('20260017', 22),
('20260018', 3), ('20260018', 6), ('20260018', 7), ('20260018', 10),
('20260019', 11), ('20260019', 15), ('20260019', 16), ('20260019', 24),
('20260020', 8), ('20260020', 12), ('20260020', 17), ('20260020', 20),
('20260021', 7), ('20260021', 9), ('20260021', 18), ('20260021', 23),
('20260022', 1), ('20260022', 3), ('20260022', 11), ('20260022', 15),
('20260023', 4), ('20260023', 5), ('20260023', 13), ('20260023', 21), ('20260023', 22),
('20260024', 2), ('20260024', 6), ('20260024', 16), ('20260024', 19);



-- Interactions et PolyCœurs de test
INSERT IGNORE INTO interactions (utilisateur_source, utilisateur_cible, est_polyCoeur, created_at) VALUES
-- 1. PolyMatchs déjà réciproques avec ton compte (12345678) -> visibles dans matchs.php
('12345678', '20260001', 1, '2026-11-10 14:20:00'),
('20260001', '12345678', 1, '2026-11-11 09:45:00'),

('12345678', '20260013', 1, '2026-11-15 18:10:00'),
('20260013', '12345678', 1, '2026-11-16 21:05:00'),

('12345678', '20260019', 1, '2026-11-20 12:30:00'),
('20260019', '12345678', 1, '2026-11-21 19:15:00'),

-- 2. Elles t'ont déjà envoyé un PolyCœur -> déclenchera un match dès que tu cliques sur ♥ dans decouvrir.php
('20260003', '12345678', 1, '2026-11-25 16:40:00'),
('20260015', '12345678', 1, '2026-11-28 20:10:00'),
('20260021', '12345678', 1, '2026-12-01 11:05:00'),

-- 4. Profil passé par toi (0) -> ne réapparaîtra pas dans decouvrir.php
('12345678', '20260009', 0, '2026-11-08 22:15:00'),

-- 5. Matchs et interactions entre utilisateurs fictifs (si tu te connectes avec un compte test)
('20260002', '20260005', 1, '2026-10-18 15:00:00'),
('20260005', '20260002', 1, '2026-10-19 17:30:00'),

('20260007', '20260023', 1, '2026-10-22 10:20:00'),
('20260023', '20260007', 1, '2026-10-23 19:50:00'),

('20260008', '20260020', 1, '2026-10-27 13:15:00'),
('20260020', '20260008', 1, '2026-10-28 21:40:00'),

('20260014', '20260017', 1, '2026-11-02 18:05:00'),
('20260004', '20260003', 1, '2026-11-04 09:30:00'),
('20260010', '20260011', 0, '2026-11-05 23:10:00');



-- Nouveaux utilisateurs fictifs
INSERT INTO utilisateurs (
    numero_etudiant, password, prenom, nom, date_naissance,
    genre, genre_recherche, bio, ville, ecole_id,
    filiere, photo_profil, promo, role, est_complet
) VALUES
(
    '20260025', 'test1234', 'Eva', 'Morel', '2005-05-19',
    'femme', 'homme',
    'Étudiante à Saclay, fan de volley, de cinéma indépendant et de cafés après les cours.',
    'Orsay', 14, 'Informatique', NULL, 'ET3', 'polyloveur', TRUE
),
(
    '20260026', 'test1234', 'Margaux', 'Lambert', '2004-10-12',
    'femme', 'homme',
    'Entre deux projets de robotique, je cherche un partenaire pour tester les meilleures adresses brunch.',
    'Paris', 15, 'Robotique', NULL, 'ET4', 'polypremium', TRUE
),
(
    '20260027', 'test1234', 'Alice', 'Fontaine', '2006-03-27',
    'femme', 'tous',
    'PeiP2 à Saclay ! Toujours partante pour une balade en vallée de Chevreuse ou une soirée jeux.',
    'Bures-sur-Yvette', 14, 'Parcours préparatoire', NULL, 'PeiP2', 'polyloveur', TRUE
),
(
    '20260028', 'test1234', 'Nina', 'Caron', '2005-01-08',
    'femme', 'homme',
    'Alternante en biotechnologies, passionnée de voyages, de photo et de concerts.',
    'Massy', 14, 'Biotechnologies', NULL, 'APP3', 'polycupidon', TRUE
),
(
    '20260029', 'test1234', 'Lucie', 'Gauthier', '2006-07-14',
    'femme', 'homme',
    'Fan d''escalade, de cuisine italienne et de séries SF. Dispo pour un verre sur Paris ou Orsay !',
    'Palaiseau', 14, 'Photonique', NULL, 'PeiP2', 'polyloveur', TRUE
),
(
    '20260030', 'test1234', 'Jade', 'Perrin', '2004-12-03',
    'femme', 'tous',
    'Amoureuse de musique live, de randonnée et de pâtisserie maison.',
    'Lille', 6, 'Génie Biologique', NULL, 'ET4', 'polyloveur', TRUE
),
(
    '20260031', 'test1234', 'Soline', 'Barbier', '2005-09-22',
    'femme', 'homme',
    'Nouvelle en ET3, j''adore courir le dimanche matin et découvrir de nouveaux restos.',
    'Antony', 14, 'Matériaux', NULL, 'ET3', 'polyloveur', TRUE
),
(
    '20260032', 'test1234', 'Paul', 'Renaud', '2005-04-04',
    'homme', 'femme',
    'Fan de foot, de jeux vidéo et de road-trips entre potes.',
    'Orsay', 14, 'Informatique', NULL, 'ET3', 'polyloveur', TRUE
);

-- Centres d'intérêt des nouveaux utilisateurs
INSERT IGNORE INTO utilisateur_interets (utilisateur_numero, interet_id) VALUES
('20260025', 7), ('20260025', 11), ('20260025', 20), ('20260025', 24),
('20260026', 11), ('20260026', 17), ('20260026', 20), ('20260026', 23),
('20260027', 4), ('20260027', 19), ('20260027', 21), ('20260027', 24),
('20260028', 9), ('20260028', 13), ('20260028', 15), ('20260028', 18),
('20260029', 5), ('20260029', 7), ('20260029', 16), ('20260029', 17),
('20260030', 4), ('20260030', 8), ('20260030', 9), ('20260030', 16),
('20260031', 3), ('20260031', 17), ('20260031', 20), ('20260031', 22),
('20260032', 1), ('20260032', 10), ('20260032', 15), ('20260032', 18);



-- Nouvelles interactions pour multiplier les matchs et tests
INSERT IGNORE INTO interactions (utilisateur_source, utilisateur_cible, est_polyCoeur, created_at) VALUES
-- 4 nouveaux PolyMatchs réciproques avec ton compte (12345678)
('12345678', '20260025', 1, '2026-11-29 14:10:00'),
('20260025', '12345678', 1, '2026-11-30 18:25:00'),

('12345678', '20260026', 1, '2026-12-02 11:50:00'),
('20260026', '12345678', 1, '2026-12-03 16:05:00'),

('12345678', '20260027', 1, '2026-12-04 20:30:00'),
('20260027', '12345678', 1, '2026-12-05 09:15:00'),

('12345678', '20260028', 1, '2026-12-06 15:45:00'),
('20260028', '12345678', 1, '2026-12-07 19:20:00'),

-- Nouveaux PolyCœurs reçus (match immédiat au clic sur ♥ dans decouvrir.php)
('20260029', '12345678', 1, '2026-12-08 17:10:00'),
('20260030', '12345678', 1, '2026-12-09 21:00:00'),

-- Interactions entre comptes secondaires
('20260032', '20260031', 1, '2026-11-12 13:20:00'),
('20260031', '20260032', 1, '2026-11-13 18:45:00');

-- Rendez-vous de test (dates futures par rapport à décembre 2026 + 1 passé pour tester le filtre)
INSERT INTO rendez_vous (utilisateur_proposeur, utilisateur_invite, date_rdv, lieu, message, statut) VALUES
-- 1. Invitations REÇUES en attente (onglet "Invitations reçues" -> boutons Accepter / Refuser)
(
    '20260001', '12345678', '2026-12-18 17:30:00',
    'Café devant Polytech Paris-Saclay',
    'Salut Arnaud ! Ça te dit qu''on prenne un café après les cours vendredi ?',
    'en_attente'
),
(
    '20260025', '12345678', '2026-12-21 19:00:00',
    'Cinéma Le Palace, Orsay',
    'On se fait une séance ciné lundi soir ?',
    'en_attente'
),

-- 2. RDV CONFIRMÉS à venir (onglet "RDV confirmés")
(
    '12345678', '20260013', '2026-12-20 11:30:00',
    'Brunch à Massy-Palaiseau',
    'Partante pour un brunch dimanche midi ?',
    'accepte'
),
(
    '20260019', '12345678', '2026-12-27 18:00:00',
    'Place du Châtelet, Paris',
    'Je passe sur Paris pendant les vacances, on va boire un verre !',
    'accepte'
),

-- 3. Invitation ENVOYÉE en attente (onglet "Invitations envoyées" -> bouton Annuler)
(
    '12345678', '20260026', '2026-12-22 18:30:00',
    'Quartier Latin, Paris',
    'Dispo mardi prochain pour aller tester une bonne adresse ?',
    'en_attente'
),

-- 4. RDV REFUSÉ à venir (onglet "Refusés / Annulés")
(
    '20260028', '12345678', '2026-12-19 14:00:00',
    'Parc de Sceaux',
    'Balade au parc samedi après-midi ?',
    'refuse'
),

-- 5. RDV PASSÉ (ne doit PAS s'afficher dans polyRdv.php grâce à DATE(date_rdv) >= CURDATE())
(
    '12345678', '20260001', '2026-11-28 16:00:00',
    'Bibliothèque Universitaire',
    'Révisions ensemble',
    'accepte'
),

-- 6. RDV entre utilisateurs secondaires (pour tester avec le compte 20260002 / test1234)
(
    '20260002', '20260005', '2026-12-23 20:00:00',
    'Pizzeria du centre, Lyon',
    'On teste la meilleure pizza de Lyon ?',
    'en_attente'
);