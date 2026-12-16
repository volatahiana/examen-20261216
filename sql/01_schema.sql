PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS salaire_journalier;
DROP TABLE IF EXISTS taux_salaire;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS intervention;
DROP TABLE IF EXISTS journee;
DROP TABLE IF EXISTS parcelle;

DROP TABLE IF EXISTS salaire_journalier_ancien;
DROP TABLE IF EXISTS journee_tracteur;
DROP TABLE IF EXISTS parametre_salaire;
DROP TABLE IF EXISTS chauffeur;
DROP TABLE IF EXISTS tracteur;
DROP TABLE IF EXISTS mois;
DROP TABLE IF EXISTS nombre;

CREATE TABLE tracteur (
    id INTEGER PRIMARY KEY,
    immatriculation TEXT NOT NULL UNIQUE,
    recette_minimum REAL NOT NULL CHECK (recette_minimum >= 0)
);
CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY,
    nom TEXT NOT NULL
);
CREATE TABLE parcelle (
    id INTEGER PRIMARY KEY,
    nom TEXT NOT NULL UNIQUE,
    surface_hectares REAL NOT NULL CHECK (surface_hectares > 0)
);
CREATE TABLE journee (
    id INTEGER PRIMARY KEY,
    date_travail TEXT NOT NULL,
    tracteur_id INTEGER NOT NULL REFERENCES tracteur(id),
    chauffeur_id INTEGER NOT NULL REFERENCES chauffeur(id),
    UNIQUE (date_travail, tracteur_id),
    UNIQUE (date_travail, chauffeur_id)
);
CREATE TABLE intervention (
    id INTEGER PRIMARY KEY,
    journee_id INTEGER NOT NULL REFERENCES journee(id),
    parcelle_id INTEGER NOT NULL REFERENCES parcelle(id),
    debut TEXT NOT NULL,
    fin TEXT NOT NULL,
    recette REAL NOT NULL CHECK (recette >= 0),
    gasoil REAL NOT NULL CHECK (gasoil >= 0),
    CHECK (fin > debut)
);
CREATE TABLE panne (
    id INTEGER PRIMARY KEY,
    tracteur_id INTEGER NOT NULL REFERENCES tracteur(id),
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,
    CHECK (date_fin >= date_debut)
);
CREATE TABLE taux_salaire (
    id INTEGER PRIMARY KEY,
    date_effet TEXT NOT NULL UNIQUE,
    taux_bas REAL NOT NULL CHECK (taux_bas >= 0 AND taux_bas <= 1),
    taux_haut REAL NOT NULL CHECK (taux_haut >= 0 AND taux_haut <= 1)
);
-- Les salaires validés conservent le minimum et le taux effectivement appliqués.
CREATE TABLE salaire_journalier (
    id INTEGER PRIMARY KEY,
    date_travail TEXT NOT NULL,
    tracteur_id INTEGER NOT NULL REFERENCES tracteur(id),
    chauffeur_id INTEGER NOT NULL REFERENCES chauffeur(id),
    recette_totale REAL NOT NULL,
    minimum_applique REAL NOT NULL,
    taux_applique REAL NOT NULL,
    montant REAL NOT NULL,
    UNIQUE (date_travail, tracteur_id, chauffeur_id)
);

CREATE TABLE mois (numero INTEGER PRIMARY KEY CHECK (numero BETWEEN 1 AND 12));
CREATE TABLE nombre (valeur INTEGER PRIMARY KEY CHECK (valeur BETWEEN 0 AND 30));

CREATE INDEX idx_journee_date ON journee(date_travail);
CREATE INDEX idx_intervention_journee ON intervention(journee_id);
CREATE INDEX idx_panne_tracteur_dates ON panne(tracteur_id, date_debut, date_fin);
CREATE INDEX idx_taux_salaire_date ON taux_salaire(date_effet);

INSERT INTO tracteur (id, immatriculation, recette_minimum) VALUES
    (1, 'TRACTEUR-001', 100000),
    (2, 'TRACTEUR-002', 80000),
    (3, 'TRACTEUR-003', 90000);
INSERT INTO chauffeur (id, nom) VALUES
    (1, 'Rabe Jean'), (2, 'Rakoto Marie'), (3, 'Andria Paul');
INSERT INTO parcelle (id, nom, surface_hectares) VALUES
    (1, 'Parcelle Antanety', 1.2),
    (2, 'Parcelle Vinaninkarena', 1.5),
    (3, 'Parcelle Ambohimena', 0.8),
    (4, 'Parcelle Betafo', 2.0);
INSERT INTO journee (id, date_travail, tracteur_id, chauffeur_id) VALUES
    (1, '2026-12-01', 1, 1), (2, '2026-12-01', 2, 2), (3, '2026-12-01', 3, 3),
    (4, '2026-12-02', 1, 1), (5, '2026-12-02', 2, 2), (6, '2026-12-02', 3, 3),
    (7, '2026-12-03', 1, 1), (8, '2026-12-03', 2, 2), (9, '2026-12-03', 3, 3);
INSERT INTO intervention (id, journee_id, parcelle_id, debut, fin, recette, gasoil) VALUES
    (1, 1, 1, '2026-12-01 08:00:00', '2026-12-01 10:00:00', 70000, 12000),
    (2, 1, 2, '2026-12-01 10:30:00', '2026-12-01 12:00:00', 50000, 9000),
    (3, 2, 3, '2026-12-01 08:15:00', '2026-12-01 11:15:00', 70000, 14000),
    (4, 3, 4, '2026-12-01 07:45:00', '2026-12-01 11:45:00', 100000, 20000),
    (5, 4, 2, '2026-12-02 08:00:00', '2026-12-02 11:00:00', 80000, 16000),
    (6, 5, 1, '2026-12-02 08:30:00', '2026-12-02 11:30:00', 100000, 18000),
    (7, 6, 3, '2026-12-02 09:00:00', '2026-12-02 12:00:00', 80000, 15000),
    (8, 7, 4, '2026-12-03 08:00:00', '2026-12-03 12:00:00', 100000, 22000),
    (9, 8, 2, '2026-12-03 08:15:00', '2026-12-03 11:15:00', 70000, 13000),
    (10, 9, 1, '2026-12-03 07:30:00', '2026-12-03 10:30:00', 120000, 19000);
INSERT INTO panne (id, tracteur_id, date_debut, date_fin) VALUES
    (1, 3, '2026-12-04', '2026-12-06');
INSERT INTO taux_salaire (id, date_effet, taux_bas, taux_haut) VALUES
    (1, '2026-01-01', 0.06, 0.20),
    (2, '2026-12-03', 0.08, 0.22);
INSERT INTO mois (numero) VALUES (1),(2),(3),(4),(5),(6),(7),(8),(9),(10),(11),(12);
INSERT INTO nombre (valeur) VALUES (0),(1),(2),(3),(4),(5),(6),(7),(8),(9),(10),(11),(12),(13),(14),(15),(16),(17),(18),(19),(20),(21),(22),(23),(24),(25),(26),(27),(28),(29),(30);
