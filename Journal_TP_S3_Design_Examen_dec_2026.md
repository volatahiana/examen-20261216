# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion |DSP6 |
| Groupe (numéro ou nom) | |
| Lien du dépôt Git |https://github.com/volatahiana/examen-20261216.git |
| SGBD choisi (MySQL ou PostgreSQL) |MySQL |
| Heure de début du TP |8h30 |
| Heure de fin du TP | |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
| RATSIMBAZAFY Itiona Art Jess |ETU004706 |itiona.ratsimba@gmail.com |itartratsimba |
| RAKOTONDRAZAKA Volatahiana |ETU004876 |volatahianarak@gmail.com |volatahiana
 |

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données |E1 | | | |
| 2. Requêtes SQL : activité et bénéfices |E1 | | | |
| 3. Pannes et disponibilité |E2 | | | |
| 4. Salaire et pourcentages modifiables |E2 | | | |
| 5. Application web (3 pages) |E1 | | | |
| Bonus : interventions les plus rentables |E2 | | | |
| Bonus : taux de pannes mensuel |E1 | | | |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| | | | |
| | | | |
| | | | |

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
| `tracteur` | Référentiel des tracteurs et recette minimum | `id`, `code`, `recette_min` |
| `chauffeur` | Référentiel des chauffeurs | `id`, `nom`, `telephone` |
| `journee_tracteur` | Affectation d'un tracteur et d'un chauffeur pour une journée | `id`, `date_jour`, `tracteur_id`, `chauffeur_id` |
| `intervention` | Travail réalisé, surface, recette et gasoil | `id`, `journee_id`, `date_debut`, `date_fin`, `hectares`, `recette`, `gasoil` |
| `panne` | Période d'indisponibilité d'un tracteur | `id`, `tracteur_id`, `date_debut`, `date_fin`, `motif` |
| `parametre_salaire` | Taux utilisés pour les nouveaux calculs | `id`, `taux_faible`, `taux_fort` |
| `salaire_journalier` | Historique figé des salaires validés | `date_jour`, `tracteur_id`, `chauffeur_id`, `total_recette`, `recette_min_applique`, `taux_applique`, `montant_salaire` |
| `mois` | Table utilitaire des 12 mois | `numero`, `nom` |
| `nombre` | Table utilitaire des nombres de 0 à 30 | `valeur` |

### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

```text

```

### 3.3 Choix de conception à justifier

- **Où est enregistré le couple chauffeur et tracteur pour une journée ?**
  Réponse : dans `journee_tracteur`. Les deux contraintes d'unicité empêchent
  de changer le chauffeur d'un tracteur en cours de journée et empêchent un
  chauffeur d'utiliser deux tracteurs le même jour.

- **Comment est modélisée la panne (période avec date de début et date de fin) ?**
  Réponse : dans `panne`, avec `date_debut` et `date_fin`, toutes deux incluses.
  `date_fin = NULL` représente une panne en cours. La disponibilité utilise
  `NOT EXISTS` pour exclure les tracteurs dont une panne couvre la date demandée.

- **Où est stocké le montant de recette minimum par tracteur ?**
  Réponse : dans `tracteur.recette_min`.

- **Où sont stockés les pourcentages de salaire (6 % et 20 %) ?**
  Réponse : dans `parametre_salaire` (`taux_faible = 6`, `taux_fort = 20`).
  Les valeurs effectivement utilisées sont ensuite copiées dans
  `salaire_journalier` au moment de la validation.

### 3.4 Script de création et données de test

Fichiers du dépôt : `sql/` (indiquer les noms)

```sql
CREATE TABLE tracteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    recette_min NUMERIC NOT NULL DEFAULT 0 CHECK (recette_min >= 0)
);

CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    telephone TEXT
);

CREATE TABLE journee_tracteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_jour TEXT NOT NULL,
    tracteur_id INTEGER NOT NULL,
    chauffeur_id INTEGER NOT NULL,
    UNIQUE (date_jour, tracteur_id),
    UNIQUE (date_jour, chauffeur_id),
    FOREIGN KEY (tracteur_id) REFERENCES tracteur(id),
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeur(id)
);

CREATE TABLE intervention (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    journee_id INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,
    hectares NUMERIC NOT NULL CHECK (hectares > 0),
    recette NUMERIC NOT NULL DEFAULT 0 CHECK (recette >= 0),
    gasoil NUMERIC NOT NULL DEFAULT 0 CHECK (gasoil >= 0),
    FOREIGN KEY (journee_id) REFERENCES journee_tracteur(id),
    CHECK (date_fin > date_debut)
);

CREATE TABLE panne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tracteur_id INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    motif TEXT,
    FOREIGN KEY (tracteur_id) REFERENCES tracteur(id),
    CHECK (date_fin IS NULL OR date_fin >= date_debut)
);

CREATE TABLE parametre_salaire (
    id INTEGER PRIMARY KEY CHECK (id = 1),
    taux_faible NUMERIC NOT NULL CHECK (taux_faible >= 0),
    taux_fort NUMERIC NOT NULL CHECK (taux_fort >= 0)
);

CREATE TABLE salaire_journalier (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_jour TEXT NOT NULL,
    tracteur_id INTEGER NOT NULL,
    chauffeur_id INTEGER NOT NULL,
    total_recette NUMERIC NOT NULL,
    recette_min_applique NUMERIC NOT NULL,
    taux_applique NUMERIC NOT NULL,
    montant_salaire NUMERIC NOT NULL,
    date_calcul TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (date_jour, tracteur_id, chauffeur_id),
    FOREIGN KEY (tracteur_id) REFERENCES tracteur(id),
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeur(id)
);
```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql
SELECT
    j.date_jour AS jour,
    t.code AS tracteur,
    c.nom AS chauffeur,
    SUM(i.hectares) AS hectares,
    SUM(i.recette) AS recette,
    SUM(i.gasoil) AS gasoil
FROM intervention i
JOIN journee_tracteur j ON j.id = i.journee_id
JOIN tracteur t ON t.id = j.tracteur_id
JOIN chauffeur c ON c.id = j.chauffeur_id
GROUP BY j.date_jour, t.id, t.code, c.id, c.nom
ORDER BY j.date_jour, t.code;

```

Résultat obtenu (copie du tableau ou capture) :

```text
jour         tracteur  chauffeur  hectares  recette  gasoil
2026-12-01   TRA-001   Rakoto     4,00      350000   75000
2026-12-01   TRA-002   Rasoa      2,00      150000   40000
2026-12-02   TRA-001   Rasoa      3,00      220000   45000
2026-12-02   TRA-002   Rakoto     1,50      120000   30000
2026-12-03   TRA-002   Rasoa      2,20      180000   35000
```

Difficultés rencontrées :

### Demande 2 – Total du bénéfice par tracteur

```sql
SELECT
    t.code AS tracteur,
    SUM(i.recette) AS recette_totale,
    SUM(i.gasoil) AS gasoil_total,
    SUM(i.recette - i.gasoil) AS benefice_total
FROM tracteur t
JOIN journee_tracteur j ON j.tracteur_id = t.id
JOIN intervention i ON i.journee_id = j.id
GROUP BY t.id, t.code
ORDER BY t.code;

```

Résultat obtenu :

```text
tracteur  recette_totale  gasoil_total  benefice_total
TRA-001   570000          120000        450000
TRA-002   450000          105000        345000


```

Vérification manuelle d'au moins un total (calcul à la main) :

### Demande 3 – Total du bénéfice par jour

```sql
SELECT
    j.date_jour AS jour,
    SUM(i.recette) AS recette_totale,
    SUM(i.gasoil) AS gasoil_total,
    SUM(i.recette - i.gasoil) AS benefice_total
FROM intervention i
JOIN journee_tracteur j ON j.id = i.journee_id
GROUP BY j.date_jour
ORDER BY j.date_jour;


```

Résultat obtenu :

```text
jour         recette_totale  gasoil_total  benefice_total
2026-12-01   500000           115000        385000
2026-12-02   340000           75000         265000
2026-12-03   180000           35000         145000

```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| 2026-12-03 | TRA-002 | TRA-002 | Oui |
| 2026-12-05 | Aucun | Aucun | Oui |
| 2026-12-06 | TRA-001, TRA-002 | TRA-001, TRA-002 | Oui |

```sql
SELECT t.id, t.code
FROM tracteur t
WHERE NOT EXISTS (
    SELECT 1
    FROM panne p
    WHERE p.tracteur_id = t.id
      AND p.date_debut <= '2026-12-03'
      AND (p.date_fin IS NULL OR p.date_fin >= '2026-12-03')
)
ORDER BY t.code;

```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql
SELECT
    j.date_jour AS jour,
    ch.nom AS chauffeur,
    t.code AS tracteur,
    SUM(i.recette) AS total_recette,
    t.recette_min,
    CASE
        WHEN SUM(i.recette) >= t.recette_min THEN p.taux_fort
        ELSE p.taux_faible
    END AS taux_applique,
    SUM(i.recette) * CASE
        WHEN SUM(i.recette) >= t.recette_min THEN p.taux_fort
        ELSE p.taux_faible
    END / 100 AS salaire
FROM intervention i
JOIN journee_tracteur j ON j.id = i.journee_id
JOIN tracteur t ON t.id = j.tracteur_id
JOIN chauffeur ch ON ch.id = j.chauffeur_id
JOIN parametre_salaire p ON p.id = 1
WHERE j.date_jour = '2026-12-01'
GROUP BY
    j.date_jour, j.tracteur_id, j.chauffeur_id,
    ch.nom, t.code, t.recette_min,
    p.taux_faible, p.taux_fort
ORDER BY ch.nom;

```

Résultat obtenu :

```text
jour         chauffeur  tracteur  total_recette  recette_min  taux  salaire
2026-12-01   Rakoto     TRA-001   350000         200000       20    70000
2026-12-01   Rasoa      TRA-002   150000         180000       6     9000

```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) :

Méthode choisie : **historisation**. La table `salaire_journalier` conserve
la recette, le minimum, le taux et le salaire au moment de la validation.
`INSERT OR IGNORE` et la clé unique empêchent de remplacer une journée déjà
validée.

Schéma de la table des pourcentages :

```sql
CREATE TABLE parametre_salaire (
    id INTEGER PRIMARY KEY CHECK (id = 1),
    taux_faible NUMERIC NOT NULL CHECK (taux_faible >= 0),
    taux_fort NUMERIC NOT NULL CHECK (taux_fort >= 0)
);

```

Test réalisé (avant et après modification) :

1. calculer le 2026-12-01 avec les taux 6 % et 20 % ;
2. cliquer sur « Valider les salaires de la journée » ;
3. remplacer les taux par 10 % et 25 % ;
4. comparer le nouveau calcul et l'historique.

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| Rakoto | 2026-12-01 | 70 000 Ar | 87 500 Ar / **70 000 Ar** | Oui |
| Rasoa | 2026-12-01 | 9 000 Ar | 15 000 Ar / **9 000 Ar** | Oui |

---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | `app/config/routes.php` |
| Contrôleurs | `app/Controllers/InterventionController.php`, `app/Controllers/SalaireController.php` |
| Modèles ou accès base de données | `app/Models/InterventionModel.php`, `PanneModel.php`, `SalaireModel.php` |
| Vues | `app/views/saisie.php`, `journalier.php`, `salaires.php`, `layout.php` |
| Configuration de la base | `app/config/config.php`, `app/config/services.php` |
| Démarrage centralisé | `public/index.php` → `app/config/bootstrap.php` |
| Base SQLite | `database/cooperative.sqlite` |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | `GET /` et `POST /interventions` | `InterventionController::create`, `store` | Oui | À compléter |
| Liste par jour avec filtre sur la date | `GET /journalier` | `InterventionController::journalier` | Oui | À compléter |
| Salaire journalier et modification des pourcentages | `GET /salaires`, `POST /salaires/valider`, `POST /parametres/taux` | `SalaireController::index`, `valider`, `updateTaux` | Oui | À compléter |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : `![saisie](captures/saisie.png)`
- Liste par jour : `![liste](captures/liste.png)`
- Salaire : `![salaire](captures/salaire.png)`

### 7.4 Fonctionnalités non terminées ou limites connues

-
-

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql
SELECT
    i.id AS intervention_id,
    j.date_jour AS jour,
    t.code AS tracteur,
    ch.nom AS chauffeur,
    i.recette - i.gasoil AS benefice
FROM intervention i
JOIN journee_tracteur j ON j.id = i.journee_id
JOIN tracteur t ON t.id = j.tracteur_id
JOIN chauffeur ch ON ch.id = j.chauffeur_id
WHERE i.recette - i.gasoil = (
    SELECT MAX(i2.recette - i2.gasoil)
    FROM intervention i2
    JOIN journee_tracteur j2 ON j2.id = i2.journee_id
    WHERE j2.date_jour = j.date_jour
)
ORDER BY j.date_jour, i.id;

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql
SELECT
    t.code AS tracteur,
    printf('%04d-%02d', 2026, m.numero) AS mois,
    COUNT(p.id) AS jours_panne,
    COUNT(p.id) * 100.0 / 22 AS taux_panne_pourcentage
FROM tracteur t
JOIN mois m
JOIN nombre n
    ON n.valeur < CAST(
        strftime(
            '%d',
            date(
                printf('%04d-%02d-01', 2026, m.numero),
                '+1 month',
                '-1 day'
            )
        ) AS INTEGER
    )
LEFT JOIN panne p
    ON p.tracteur_id = t.id
   AND date(
        printf('%04d-%02d-01', 2026, m.numero),
        '+' || n.valeur || ' day'
   ) BETWEEN p.date_debut
         AND CASE
                WHEN p.date_fin IS NULL THEN date('now', 'localtime')
                ELSE p.date_fin
             END
GROUP BY t.id, t.code, m.numero
ORDER BY m.numero, t.code;

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | | | | | |
| 2 | | | | | |
| 3 | | | | | |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

-

### Points bloquants restants

-

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 :

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : 
