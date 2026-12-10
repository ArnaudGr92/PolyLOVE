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
('123456789', 'admin123', 'Arnaud', 'Admin', '2006-03-13', 'homme', 14, 'polyadmin'),
('12345678', 'arnaudgrand', 'Arnaud', 'Grandchamp', '2006-03-13', 'homme', 14, 'polyloveur'); ;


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