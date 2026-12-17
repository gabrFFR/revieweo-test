-- =========================================================
--  REVIEWEO - base de données
--  À coller dans phpMyAdmin > onglet SQL > Exécuter
-- =========================================================

DROP DATABASE IF EXISTS reviewe0;
CREATE DATABASE reviewe0 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE reviewe0;

-- Utilisateurs (role : 1 = utilisateur, 2 = critique, 3 = admin)
CREATE TABLE `user` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('utilisateur', 'critique', 'admin') NOT NULL DEFAULT 'utilisateur'
) ENGINE=InnoDB;

-- Catégories (genres)
CREATE TABLE categorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

-- Films et séries (table ajoutée par rapport au schéma du sujet)
CREATE TABLE oeuvre (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,    
    type ENUM('film', 'serie') NOT NULL,
    date_sortie DATE,
    resume TEXT,
    affiche VARCHAR(255)
);

-- Critiques
CREATE TABLE critique (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    note INT NOT NULL,
    date_creation DATE NOT NULL DEFAULT (CURRENT_DATE),
    epingle BOOLEAN NOT NULL DEFAULT 0,
    id_user INT NOT NULL,
    id_oeuvre INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES user(id) ON DELETE CASCADE,
    FOREIGN KEY (id_oeuvre) REFERENCES oeuvre(id) ON DELETE CASCADE
);

-- Likes (un seul like par utilisateur et par critique)
CREATE TABLE likes (
    id_user INT NOT NULL,
    id_critique INT NOT NULL,
    PRIMARY KEY (id_user, id_critique),
    FOREIGN KEY (id_user) REFERENCES user(id) ON DELETE CASCADE,
    FOREIGN KEY (id_critique) REFERENCES critique(id) ON DELETE CASCADE
);

CREATE TABLE critique_categorie (
    id_critique INT NOT NULL,
    id_categorie INT NOT NULL,
    PRIMARY KEY (id_critique, id_categorie),
    FOREIGN KEY (id_critique) REFERENCES critique(id) ON DELETE CASCADE,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id) ON DELETE CASCADE
);

-- Commentaires sur les films et séries
CREATE TABLE commentaire (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    id_oeuvre     INT NOT NULL,
    id_user       INT NOT NULL,
    contenu       TEXT NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_oeuvre) REFERENCES oeuvre(id) ON DELETE CASCADE,
    FOREIGN KEY (id_user)   REFERENCES `user`(id) ON DELETE CASCADE
);

-- ===== Données =====

INSERT INTO categorie (nom) VALUES
('Action'), ('Aventure'), ('Comédie'), ('Drame'), ('Science-fiction'),
('Fantastique'), ('Thriller'), ('Animation'), ('Policier'), ('Horreur');

-- Les 40 films et séries de la page d'accueil
-- (affiche : nom du fichier dans le dossier affiches/, ou lien complet)
INSERT INTO oeuvre (titre, type, date_sortie, resume, affiche) VALUES
('Titanic', 'film', '1998-01-07', 'En 1912, Rose, jeune aristocrate promise à un mariage arrangé, rencontre Jack, un artiste sans le sou, à bord du paquebot réputé insubmersible lors de sa traversée inaugurale.', 'titanic.png'),
('Avatar', 'film', '2009-12-16', 'Sur la lune Pandora, Jake Sully, ancien marine paraplégique, prend le contrôle d''un corps hybride pour infiltrer le peuple Na''vi, et se retrouve partagé entre deux mondes.', 'avatar.jpg'),
('Avengers: Endgame', 'film', '2019-04-24', 'Après la victoire de Thanos, qui a anéanti la moitié de l''univers, les Avengers survivants se rassemblent une dernière fois pour tenter de réparer le désastre.', 'avengers-endgame.jpg'),
('Le Parrain', 'film', '1972-10-18', 'Don Vito Corleone dirige l''une des plus puissantes familles de la mafia new-yorkaise. Son fils Michael, qui voulait rester à l''écart, se retrouve peu à peu entraîné dans les affaires familiales.', 'le-parrain.jpg'),
('Inception', 'film', '2010-07-21', 'Dom Cobb est un voleur d''un genre unique : il s''infiltre dans les rêves pour y dérober des secrets. On lui propose une dernière mission, à l''inverse de d''habitude : implanter une idée dans l''esprit d''un homme.', 'inception.jpg'),
('The Dark Knight', 'film', '2008-08-13', 'Batman, aidé du lieutenant Gordon et du procureur Harvey Dent, s''attaque au crime organisé de Gotham, jusqu''à l''arrivée d''un criminel imprévisible : le Joker.', 'the-dark-knight.jpg'),
('Forrest Gump', 'film', '1994-10-05', 'Assis sur un banc, Forrest Gump, homme simple au grand cœur, raconte sa vie extraordinaire, qui a croisé sans qu''il le cherche les grands moments de l''histoire américaine.', 'forrest-gump.jpg'),
('Pulp Fiction', 'film', '1994-10-26', 'À Los Angeles, les destins de deux tueurs à gages, d''un boxeur, d''un caïd et de sa femme, et d''un couple de braqueurs s''entremêlent dans des histoires racontées dans le désordre.', 'pulp-fiction.jpg'),
('Le Seigneur des anneaux : La Communauté de l''anneau', 'film', '2001-12-19', 'Le jeune hobbit Frodon hérite d''un anneau maléfique. Avec huit compagnons, il part pour un long voyage afin de le détruire avant que le Seigneur des ténèbres, Sauron, ne le retrouve.', 'le-seigneur-des-anneaux.jpg'),
('La Reine des neiges', 'film', '2013-12-04', 'Quand sa sœur Elsa, dotée de pouvoirs glacés, plonge par accident le royaume d''Arendelle dans un hiver éternel, la courageuse Anna part à sa recherche avec un montagnard, son renne et un bonhomme de neige.', 'la-reine-des-neiges.jpg'),
('Star Wars : Un nouvel espoir', 'film', '1977-10-19', 'Dans une galaxie lointaine, très lointaine, le jeune fermier Luke Skywalker se retrouve embarqué dans la lutte de l''Alliance rebelle contre l''Empire galactique et le redoutable Dark Vador.', 'star-wars.jpg'),
('Jurassic Park', 'film', '1993-10-20', 'Sur une île au large du Costa Rica, un milliardaire a créé un parc d''attractions peuplé de dinosaures recréés grâce à la génétique. La visite d''un groupe d''experts tourne au cauchemar.', 'jurassic-park.jpg'),
('Le Roi lion', 'film', '1994-11-09', 'Simba, jeune lionceau héritier du trône, doit fuir son royaume après un drame orchestré par son oncle Scar. Un jour, il devra affronter son passé.', 'le-roi-lion.jpg'),
('Matrix', 'film', '1999-06-23', 'Le hacker Neo découvre que le monde dans lequel il vit n''est qu''une simulation contrôlée par des machines, et rejoint un groupe de rebelles mené par Morpheus.', 'matrix.png'),
('Interstellar', 'film', '2014-11-05', 'Alors que la Terre se meurt, un ancien pilote de la NASA part avec une équipe d''explorateurs à travers un trou de ver, à la recherche d''une nouvelle planète habitable pour l''humanité.', 'interstellar.jpg'),
('Intouchables', 'film', '2011-11-02', 'Philippe, riche aristocrate tétraplégique, engage comme aide à domicile Driss, un jeune de banlieue tout juste sorti de prison. Entre eux va naître une amitié improbable.', 'intouchables.jpg'),
('Les Évadés', 'film', '1995-03-01', 'Condamné à perpétuité pour un double meurtre qu''il affirme ne pas avoir commis, le banquier Andy Dufresne tente de survivre à la prison de Shawshank, où il se lie d''amitié avec Red.', 'les-evades.jpg'),
('Gladiator', 'film', '2000-06-20', 'Trahi et réduit en esclavage, le général romain Maximus devient gladiateur et se bat dans l''arène dans l''espoir de se venger de l''empereur Commode.', 'gladiator.png'),
('Retour vers le futur', 'film', '1985-10-30', 'Le lycéen Marty McFly est propulsé en 1955 à bord d''une DeLorean transformée en machine à remonter le temps par son ami le Doc. Il doit tout faire pour que ses parents tombent amoureux.', 'retour-vers-le-futur.jpg'),
('Joker', 'film', '2019-10-09', 'À Gotham City, Arthur Fleck, comédien raté et rejeté par la société, sombre peu à peu dans la folie et devient le célèbre criminel connu sous le nom de Joker.', 'joker.jpg'),
('Breaking Bad', 'serie', '2008-01-20', 'Walter White, professeur de chimie atteint d''un cancer, se lance dans la fabrication de méthamphétamine pour assurer l''avenir de sa famille.', 'https://static.tvmaze.com/uploads/images/medium_portrait/501/1253519.jpg'),
('Game of Thrones', 'serie', '2011-04-17', 'Sur le continent de Westeros, de grandes familles nobles se livrent une guerre sans merci pour le Trône de fer, tandis qu''une menace ancienne se réveille au-delà du Mur.', 'https://static.tvmaze.com/uploads/images/medium_portrait/498/1245274.jpg'),
('Stranger Things', 'serie', '2016-07-15', 'Dans les années 1980, à Hawkins, un petit garçon disparaît mystérieusement. Ses amis, sa famille et le chef de la police se retrouvent face à des expériences secrètes et à des forces surnaturelles.', 'https://static.tvmaze.com/uploads/images/medium_portrait/595/1489169.jpg'),
('Friends', 'serie', '1994-09-22', 'À New York, six amis partagent leurs amours, leurs galères et leurs fous rires, souvent autour d''un café au Central Perk.', 'https://static.tvmaze.com/uploads/images/medium_portrait/41/104565.jpg'),
('The Office', 'serie', '2005-03-24', 'Un faux documentaire sur le quotidien des employés d''une entreprise de papier de Scranton, dirigés par Michael Scott, un patron aussi maladroit que gênant.', 'https://static.tvmaze.com/uploads/images/medium_portrait/481/1204342.jpg'),
('La Casa de Papel', 'serie', '2017-05-02', 'Un mystérieux homme surnommé le Professeur réunit huit braqueurs pour réaliser le casse du siècle : prendre d''assaut la Fabrique nationale de la monnaie d''Espagne.', 'https://static.tvmaze.com/uploads/images/medium_portrait/376/940830.jpg'),
('Squid Game', 'serie', '2021-09-17', 'Des centaines de personnes criblées de dettes acceptent de participer à des jeux d''enfants pour remporter une somme colossale. Mais derrière les règles se cache un enjeu mortel.', 'https://static.tvmaze.com/uploads/images/medium_portrait/576/1440521.jpg'),
('The Walking Dead', 'serie', '2010-10-31', 'Le shérif adjoint Rick Grimes se réveille du coma dans un monde envahi par les morts-vivants et part à la recherche de sa famille, au milieu d''autres survivants.', 'https://static.tvmaze.com/uploads/images/medium_portrait/424/1061900.jpg'),
('Peaky Blinders', 'serie', '2013-09-12', 'À Birmingham, au lendemain de la Première Guerre mondiale, Thomas Shelby et son gang familial, les Peaky Blinders, étendent leur empire criminel.', 'https://static.tvmaze.com/uploads/images/medium_portrait/48/122213.jpg'),
('The Crown', 'serie', '2016-11-04', 'La vie de la reine Élisabeth II, de son mariage à la fin des années 1940 aux défis politiques et personnels de son long règne.', 'https://static.tvmaze.com/uploads/images/medium_portrait/632/1580063.jpg'),
('Grey''s Anatomy', 'serie', '2005-03-27', 'Meredith Grey et d''autres jeunes internes en chirurgie font leurs débuts dans un grand hôpital de Seattle, entre urgences médicales et histoires de cœur.', 'https://static.tvmaze.com/uploads/images/medium_portrait/644/1611931.jpg'),
('Les Simpson', 'serie', '1989-12-17', 'Homer, Marge, Bart, Lisa et Maggie forment une famille jaune et déjantée de la ville de Springfield, dans une satire culte de la société américaine.', 'https://static.tvmaze.com/uploads/images/medium_portrait/637/1594614.jpg'),
('Sherlock', 'serie', '2010-07-25', 'Le célèbre détective Sherlock Holmes et son ami le docteur Watson résolvent des enquêtes dans le Londres du XXIe siècle.', 'https://static.tvmaze.com/uploads/images/medium_portrait/171/428042.jpg'),
('Dark', 'serie', '2017-12-01', 'Dans une petite ville allemande, la disparition d''un enfant révèle les secrets de quatre familles, liées par un mystère qui s''étend sur plusieurs générations.', 'https://static.tvmaze.com/uploads/images/medium_portrait/504/1262352.jpg'),
('The Witcher', 'serie', '2019-12-20', 'Geralt de Riv, chasseur de monstres solitaire, voit son destin lié à celui d''une puissante magicienne et d''une jeune princesse, dans un monde déchiré par la guerre.', 'https://static.tvmaze.com/uploads/images/medium_portrait/594/1486674.jpg'),
('Lupin', 'serie', '2021-01-08', 'Inspiré par les aventures d''Arsène Lupin, Assane Diop entreprend de venger son père, accusé à tort d''un vol par une riche famille.', 'https://static.tvmaze.com/uploads/images/medium_portrait/646/1617244.jpg'),
('Mercredi', 'serie', '2022-11-23', 'Mercredi Addams, élève au caractère glacial, arrive à l''académie Nevermore, où elle enquête sur une série de meurtres qui terrorise la ville.', 'https://static.tvmaze.com/uploads/images/medium_portrait/657/1643958.jpg'),
('Prison Break', 'serie', '2005-08-29', 'Pour sauver son frère, condamné à mort pour un crime qu''il n''a pas commis, l''ingénieur Michael Scofield se fait volontairement incarcérer et prépare leur évasion.', 'https://static.tvmaze.com/uploads/images/medium_portrait/104/261034.jpg'),
('The Last of Us', 'serie', '2023-01-15', 'Vingt ans après qu''une pandémie a ravagé le monde, le contrebandier Joel est chargé d''escorter Ellie, une adolescente, à travers des États-Unis dévastés.', 'https://static.tvmaze.com/uploads/images/medium_portrait/563/1409008.jpg'),
('Black Mirror', 'serie', '2011-12-04', 'Chaque épisode raconte une histoire indépendante qui explore la face sombre des nouvelles technologies et leur impact sur nos vies.', 'https://static.tvmaze.com/uploads/images/medium_portrait/564/1411764.jpg');

-- Ajouter une colonne pour les liens JustWatch
ALTER TABLE oeuvre
ADD COLUMN lien_justwatch VARCHAR(500) DEFAULT NULL;

-- Ajouter les 40 liens JustWatch
UPDATE oeuvre
SET lien_justwatch = CASE titre

-- ===== FILMS =====

WHEN 'Titanic'
THEN 'https://www.justwatch.com/fr/film/titanic'

WHEN 'Avatar'
THEN 'https://www.justwatch.com/fr/film/avatar'

WHEN 'Avengers: Endgame'
THEN 'https://www.justwatch.com/fr/film/avengers-4'

WHEN 'Le Parrain'
THEN 'https://www.justwatch.com/fr/film/le-parrain'

WHEN 'Inception'
THEN 'https://www.justwatch.com/fr/film/inception'

WHEN 'The Dark Knight'
THEN 'https://www.justwatch.com/fr/film/the-dark-knight-le-chevalier-noir'

WHEN 'Forrest Gump'
THEN 'https://www.justwatch.com/fr/film/forrest-gump'

WHEN 'Pulp Fiction'
THEN 'https://www.justwatch.com/fr/film/pulp-fiction'

WHEN 'Le Seigneur des anneaux : La Communauté de l''anneau'
THEN 'https://www.justwatch.com/fr/film/le-seigneur-des-anneaux-i-la-communaute-de-lanneau'

WHEN 'La Reine des neiges'
THEN 'https://www.justwatch.com/fr/film/la-reine-des-neiges'

WHEN 'Star Wars : Un nouvel espoir'
THEN 'https://www.justwatch.com/fr/film/star-wars-episode-iv-un-nouvel-espoir'

WHEN 'Jurassic Park'
THEN 'https://www.justwatch.com/fr/film/jurassic-park'

WHEN 'Le Roi lion'
THEN 'https://www.justwatch.com/fr/film/le-roi-lion'

WHEN 'Matrix'
THEN 'https://www.justwatch.com/fr/film/matrix'

WHEN 'Interstellar'
THEN 'https://www.justwatch.com/fr/film/interstellar'

WHEN 'Intouchables'
THEN 'https://www.justwatch.com/fr/film/intouchables'

WHEN 'Les Évadés'
THEN 'https://www.justwatch.com/fr/film/les-evades'

WHEN 'Gladiator'
THEN 'https://www.justwatch.com/fr/film/gladiator-2000'

WHEN 'Retour vers le futur'
THEN 'https://www.justwatch.com/fr/film/retour-vers-le-futur'

WHEN 'Joker'
THEN 'https://www.justwatch.com/fr/film/joker-2019'


-- ===== SÉRIES =====

WHEN 'Breaking Bad'
THEN 'https://www.justwatch.com/fr/serie/breaking-bad'

WHEN 'Game of Thrones'
THEN 'https://www.justwatch.com/fr/serie/game-of-thrones'

WHEN 'Stranger Things'
THEN 'https://www.justwatch.com/fr/serie/stranger-things'

WHEN 'Friends'
THEN 'https://www.justwatch.com/fr/serie/friends'

WHEN 'The Office'
THEN 'https://www.justwatch.com/fr/serie/the-office-us'

WHEN 'La Casa de Papel'
THEN 'https://www.justwatch.com/fr/serie/la-casa-de-papel'

WHEN 'Squid Game'
THEN 'https://www.justwatch.com/fr/serie/ojingeo-geim'

WHEN 'The Walking Dead'
THEN 'https://www.justwatch.com/fr/serie/the-walking-dead'

WHEN 'Peaky Blinders'
THEN 'https://www.justwatch.com/fr/serie/peaky-blinders'

WHEN 'The Crown'
THEN 'https://www.justwatch.com/fr/serie/the-crown'

WHEN 'Grey''s Anatomy'
THEN 'https://www.justwatch.com/fr/serie/greys-anatomy'

WHEN 'Les Simpson'
THEN 'https://www.justwatch.com/fr/serie/les-simpson'

WHEN 'Sherlock'
THEN 'https://www.justwatch.com/fr/serie/sherlock'

WHEN 'Dark'
THEN 'https://www.justwatch.com/fr/serie/dark'

WHEN 'The Witcher'
THEN 'https://www.justwatch.com/fr/serie/the-witcher'

WHEN 'Lupin'
THEN 'https://www.justwatch.com/fr/serie/lupin'

WHEN 'Mercredi'
THEN 'https://www.justwatch.com/fr/serie/wednesday'

WHEN 'Prison Break'
THEN 'https://www.justwatch.com/fr/serie/prison-break'

WHEN 'The Last of Us'
THEN 'https://www.justwatch.com/fr/serie/the-last-of-us'

WHEN 'Black Mirror'
THEN 'https://www.justwatch.com/fr/serie/black-mirror'

ELSE lien_justwatch
END;

ALTER TABLE commentaire ADD COLUMN note TINYINT NULL AFTER contenu; 