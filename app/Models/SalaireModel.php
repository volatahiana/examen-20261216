<?php

namespace App\Models;

use PDO;

class SalaireModel
{
    public function __construct(private PDO $db) {}

    public function parametres(string $date='9999-12-31'): array
    {
        $q=$this->db->prepare('SELECT * FROM taux_salaire WHERE date_effet=(SELECT MAX(date_effet) FROM taux_salaire WHERE date_effet<=?)');
        $q->execute([$date]); return $q->fetch() ?: [];
    }
    public function tracteurs(): array
    {
        return $this->db->query('SELECT id,immatriculation AS code,recette_minimum AS recette_min FROM tracteur ORDER BY immatriculation')->fetchAll();
    }
    public function calculs(string $date): array
    {
        $q=$this->db->prepare('SELECT j.date_travail AS date_jour,j.tracteur_id,j.chauffeur_id,SUM(i.recette) AS total_recette,t.immatriculation AS tracteur,c.nom AS chauffeur,t.recette_minimum AS recette_min,CASE WHEN SUM(i.recette)>=t.recette_minimum THEN taux.taux_haut ELSE taux.taux_bas END AS taux_applique,SUM(i.recette)*CASE WHEN SUM(i.recette)>=t.recette_minimum THEN taux.taux_haut ELSE taux.taux_bas END AS montant_salaire FROM intervention i JOIN journee j ON j.id=i.journee_id JOIN tracteur t ON t.id=j.tracteur_id JOIN chauffeur c ON c.id=j.chauffeur_id JOIN taux_salaire taux ON taux.date_effet=(SELECT MAX(t2.date_effet) FROM taux_salaire t2 WHERE t2.date_effet<=j.date_travail) WHERE j.date_travail=? GROUP BY j.id,j.date_travail,j.tracteur_id,j.chauffeur_id,t.immatriculation,c.nom,t.recette_minimum,taux.taux_bas,taux.taux_haut ORDER BY c.nom,t.immatriculation');
        $q->execute([$date]); return $q->fetchAll();
    }
    public function valider(string $date): int
    {
        $q=$this->db->prepare('INSERT OR IGNORE INTO salaire_journalier (date_travail,tracteur_id,chauffeur_id,recette_totale,minimum_applique,taux_applique,montant) VALUES (?,?,?,?,?,?,?)');
        $this->db->beginTransaction(); $n=0;
        try { foreach($this->calculs($date) as $r) { $q->execute([$r['date_jour'],$r['tracteur_id'],$r['chauffeur_id'],$r['total_recette'],$r['recette_min'],$r['taux_applique'],$r['montant_salaire']]); $n+=$q->rowCount(); } $this->db->commit(); }
        catch(\Throwable $e){ if($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
        return $n;
    }
    public function historique(string $date): array
    {
        $q=$this->db->prepare('SELECT s.*,s.date_travail AS date_jour,s.montant AS montant_salaire,t.immatriculation AS tracteur,c.nom AS chauffeur FROM salaire_journalier s JOIN tracteur t ON t.id=s.tracteur_id JOIN chauffeur c ON c.id=s.chauffeur_id WHERE s.date_travail=? ORDER BY c.nom,t.immatriculation');
        $q->execute([$date]); return $q->fetchAll();
    }
    public function updateTaux(float $bas,float $haut,string $effet): void
    {
        $q=$this->db->prepare('INSERT INTO taux_salaire (date_effet,taux_bas,taux_haut) VALUES (?,?,?) ON CONFLICT(date_effet) DO UPDATE SET taux_bas=excluded.taux_bas,taux_haut=excluded.taux_haut');
        $q->execute([$effet,$bas,$haut]);
    }
    public function updateRecetteMin(int $id,float $minimum): void
    {
        $q=$this->db->prepare('UPDATE tracteur SET recette_minimum=? WHERE id=?'); $q->execute([$minimum,$id]);
    }
}
