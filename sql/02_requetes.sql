-- 1. Journal quotidien : surfaces des parcelles, recettes et gasoil
SELECT j.date_travail, t.immatriculation, c.nom AS chauffeur,
       SUM(p.surface_hectares) AS hectares,
       SUM(i.recette) AS recette, SUM(i.gasoil) AS gasoil,
       SUM(i.recette - i.gasoil) AS benefice
FROM intervention i
JOIN journee j ON j.id = i.journee_id
JOIN tracteur t ON t.id = j.tracteur_id
JOIN chauffeur c ON c.id = j.chauffeur_id
JOIN parcelle p ON p.id = i.parcelle_id
GROUP BY j.id, j.date_travail, t.immatriculation, c.nom
ORDER BY j.date_travail, t.immatriculation;

-- 2. Totaux et bénéfice par tracteur
SELECT t.immatriculation, SUM(p.surface_hectares) AS hectares,
       SUM(i.recette) AS recette, SUM(i.gasoil) AS gasoil,
       SUM(i.recette - i.gasoil) AS benefice
FROM intervention i
JOIN journee j ON j.id = i.journee_id
JOIN tracteur t ON t.id = j.tracteur_id
JOIN parcelle p ON p.id = i.parcelle_id
GROUP BY t.id, t.immatriculation
ORDER BY t.immatriculation;

-- 3. Totaux et bénéfice par jour
SELECT j.date_travail, SUM(p.surface_hectares) AS hectares,
       SUM(i.recette) AS recette, SUM(i.gasoil) AS gasoil,
       SUM(i.recette - i.gasoil) AS benefice
FROM intervention i
JOIN journee j ON j.id = i.journee_id
JOIN parcelle p ON p.id = i.parcelle_id
GROUP BY j.date_travail
ORDER BY j.date_travail;

-- 4. Tracteurs disponibles le 3 décembre (date limite incluse)
SELECT t.id, t.immatriculation
FROM tracteur t
WHERE NOT EXISTS (
    SELECT 1 FROM panne p
    WHERE p.tracteur_id = t.id
      AND p.date_debut <= '2026-12-03'
      AND p.date_fin >= '2026-12-03'
)
ORDER BY t.immatriculation;

-- 5. Salaire calculé avec le taux applicable à la date de travail
SELECT j.date_travail, c.nom AS chauffeur, t.immatriculation,
       SUM(i.recette) AS recette_totale, t.recette_minimum,
       CASE WHEN SUM(i.recette) >= t.recette_minimum
            THEN taux.taux_haut ELSE taux.taux_bas END AS taux_applique,
       SUM(i.recette) * CASE WHEN SUM(i.recette) >= t.recette_minimum
            THEN taux.taux_haut ELSE taux.taux_bas END AS salaire
FROM intervention i
JOIN journee j ON j.id = i.journee_id
JOIN tracteur t ON t.id = j.tracteur_id
JOIN chauffeur c ON c.id = j.chauffeur_id
JOIN taux_salaire taux ON taux.date_effet = (
    SELECT MAX(t2.date_effet) FROM taux_salaire t2
    WHERE t2.date_effet <= j.date_travail
)
WHERE j.date_travail = '2026-12-01'
GROUP BY j.id, j.date_travail, c.nom, t.immatriculation,
         t.recette_minimum, taux.taux_bas, taux.taux_haut
ORDER BY c.nom;

-- 6. Historique des salaires déjà validés
SELECT s.date_travail, c.nom AS chauffeur, t.immatriculation,
       s.recette_totale, s.minimum_applique, s.taux_applique, s.montant
FROM salaire_journalier s
JOIN tracteur t ON t.id = s.tracteur_id
JOIN chauffeur c ON c.id = s.chauffeur_id
ORDER BY s.date_travail, c.nom;

-- 7. Intervention(s) la/les plus rentable(s) pour chaque jour
SELECT i.id AS intervention_id, j.date_travail,
       t.immatriculation, c.nom AS chauffeur,
       i.recette - i.gasoil AS benefice
FROM intervention i
JOIN journee j ON j.id = i.journee_id
JOIN tracteur t ON t.id = j.tracteur_id
JOIN chauffeur c ON c.id = j.chauffeur_id
WHERE i.recette - i.gasoil = (
    SELECT MAX(i2.recette - i2.gasoil)
    FROM intervention i2
    JOIN journee j2 ON j2.id = i2.journee_id
    WHERE j2.date_travail = j.date_travail
)
ORDER BY j.date_travail, i.id;

-- 8. Taux mensuel des jours de panne / 22 jours de travail
SELECT t.immatriculation,
       printf('%04d-%02d', 2026, m.numero) AS mois,
       COUNT(p.id) AS jours_panne,
       COUNT(p.id) * 100.0 / 22 AS taux_panne_pourcentage
FROM tracteur t
JOIN mois m
JOIN nombre n ON n.valeur < CAST(strftime(
    '%d', date(printf('%04d-%02d-01', 2026, m.numero), '+1 month', '-1 day')
) AS INTEGER)
LEFT JOIN panne p ON p.tracteur_id = t.id
    AND date(printf('%04d-%02d-01', 2026, m.numero), '+' || n.valeur || ' day')
        BETWEEN p.date_debut AND p.date_fin
GROUP BY t.id, t.immatriculation, m.numero
ORDER BY m.numero, t.immatriculation;
