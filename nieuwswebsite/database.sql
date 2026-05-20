CREATE DATABASE IF NOT EXISTS nieuwswebsite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nieuwswebsite;

-- ----------------------------------------
-- Tabel: categorieen
-- ----------------------------------------
CREATE TABLE categorieen (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(100) NOT NULL
);

-- ----------------------------------------
-- Tabel: artikelen
-- ----------------------------------------
CREATE TABLE artikelen (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    titel        VARCHAR(255) NOT NULL,
    inhoud       TEXT NOT NULL,
    categorie_id INT NOT NULL,
    datum        DATETIME DEFAULT CURRENT_TIMESTAMP,
    leescount    INT DEFAULT 0,
    FOREIGN KEY (categorie_id) REFERENCES categorieen(id) ON DELETE CASCADE
);

-- ----------------------------------------
-- Tabel: tips (Tip-een-vriend)
-- ----------------------------------------
CREATE TABLE tips (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    artikel_id INT NOT NULL,
    naam_van   VARCHAR(100) NOT NULL,
    email_naar VARCHAR(150) NOT NULL,
    bericht    TEXT,
    verstuurd  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (artikel_id) REFERENCES artikelen(id) ON DELETE CASCADE
);

-- ----------------------------------------
-- Tabel: reacties (EXTRA FUNCTIE)
-- Bezoekers kunnen reageren op artikelen
-- ----------------------------------------
CREATE TABLE reacties (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    artikel_id INT NOT NULL,
    naam       VARCHAR(100) NOT NULL,
    reactie    TEXT NOT NULL,
    datum      DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (artikel_id) REFERENCES artikelen(id) ON DELETE CASCADE
);

-- ----------------------------------------
-- Voorbeelddata: categorieën
-- ----------------------------------------
INSERT INTO categorieen (naam) VALUES
    ('Nieuws'),
    ('Sport'),
    ('Technologie'),
    ('Economie'),
    ('Cultuur');

-- ----------------------------------------
-- Voorbeelddata: artikelen
-- ----------------------------------------
INSERT INTO artikelen (titel, inhoud, categorie_id, leescount) VALUES
(
    'Welkom op de nieuwswebsite',
    'Dit is het eerste artikel op onze nieuwswebsite. Hier vind je het laatste nieuws over allerlei onderwerpen. Gebruik het hoofdmenu om een categorie te kiezen.',
    1, 5
),
(
    'Ajax wint de landstitel',
    'Ajax heeft gisteravond de landstitel gewonnen na een spannende wedstrijd tegen PSV. Met een score van 3-1 pakten zij het kampioenschap in de laatste speelronde.',
    2, 12
),
(
    'Nieuw AI-model van Dutch tech startup',
    'Een Nederlandse startup heeft een revolutionair AI-model gelanceerd dat in staat is om complexe medische diagnoses te stellen. Het model is getraind op miljoenen patiëntendossiers.',
    3, 8
),
(
    'Inflatie daalt naar 2,1 procent',
    'Het Centraal Bureau voor de Statistiek (CBS) meldt dat de inflatie in Nederland is gedaald naar 2,1 procent. Dit is het laagste niveau in drie jaar tijd.',
    4, 3
),
(
    'Rijksmuseum opent nieuwe tentoonstelling',
    'Het Rijksmuseum in Amsterdam opent volgende week een nieuwe tentoonstelling over de Gouden Eeuw. Er zijn meer dan 200 schilderijen te bewonderen van bekende meesters.',
    5, 7
);

-- ----------------------------------------
-- Voorbeelddata: reacties
-- ----------------------------------------
INSERT INTO reacties (artikel_id, naam, reactie) VALUES
(1, 'Jan de Vries', 'Leuke website, ik lees hier graag het nieuws!'),
(2, 'Emma Bakker',  'Geweldig voor Ajax! Hopelijk winnen ze ook volgend jaar.'),
(3, 'Peter Smit',   'Interessant artikel over AI. Benieuwd hoe dit zich verder ontwikkelt.');
