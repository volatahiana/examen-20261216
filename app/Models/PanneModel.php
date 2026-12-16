<?php

namespace App\Models;

use PDO;

class PanneModel
{
    public function __construct(private PDO $db) {}

    public function create(array $data): void
    {
        $q=$this->db->prepare('INSERT INTO panne (tracteur_id,date_debut,date_fin) VALUES (?,?,?)');
        $q->execute([$data['tracteur_id'],$data['date_debut'],$data['date_fin']]);
    }
    public function chevauche(int $tracteurId,string $debut,?string $fin): bool
    {
        $q=$this->db->prepare("SELECT COUNT(*) FROM panne WHERE tracteur_id=? AND date_debut<=? AND date_fin>=?");
        $q->execute([$tracteurId,$fin ?? '9999-12-31',$debut]); return (int)$q->fetchColumn()>0;
    }
    public function all(): array
    {
        return $this->db->query('SELECT p.*,t.immatriculation AS tracteur FROM panne p JOIN tracteur t ON t.id=p.tracteur_id ORDER BY p.date_debut DESC,p.id DESC')->fetchAll();
    }
    public function disponibles(string $date): array
    {
        $q=$this->db->prepare('SELECT t.id,t.immatriculation AS code FROM tracteur t WHERE NOT EXISTS (SELECT 1 FROM panne p WHERE p.tracteur_id=t.id AND p.date_debut<=? AND p.date_fin>=?) ORDER BY t.immatriculation');
        $q->execute([$date,$date]); return $q->fetchAll();
    }
    public function tauxMensuel(int $annee): array
    {
        $annee=max(2000,min(2100,$annee));
        $sql="SELECT t.id AS tracteur_id,t.immatriculation AS tracteur,printf('%04d-%02d',{$annee},m.numero) AS mois,COUNT(p.id) AS jours_panne,COUNT(p.id)*100.0/22 AS taux_panne_pourcentage FROM tracteur t JOIN mois m JOIN nombre n ON n.valeur<CAST(strftime('%d',date(printf('%04d-%02d-01',{$annee},m.numero),'+1 month','-1 day')) AS INTEGER) LEFT JOIN panne p ON p.tracteur_id=t.id AND date(printf('%04d-%02d-01',{$annee},m.numero),'+'||n.valeur||' day') BETWEEN p.date_debut AND p.date_fin GROUP BY t.id,t.immatriculation,m.numero ORDER BY m.numero,t.immatriculation";
        return $this->db->query($sql)->fetchAll();
    }
}
