<?php

namespace App\Models;

use PDO;
use RuntimeException;

class InterventionModel
{
    public function __construct(private PDO $db) {}

    public function options(): array
    {
        return [
            'tracteurs' => $this->db->query('SELECT id, immatriculation, immatriculation AS code, recette_minimum FROM tracteur ORDER BY immatriculation')->fetchAll(),
            'chauffeurs' => $this->db->query('SELECT id, nom FROM chauffeur ORDER BY nom')->fetchAll(),
            'parcelles' => $this->db->query('SELECT id, nom, surface_hectares FROM parcelle ORDER BY nom')->fetchAll(),
        ];
    }

    public function create(array $data): int
    {
        $jour = substr($data['debut'], 0, 10);
        $this->db->beginTransaction();
        try {
            $q = $this->db->prepare('SELECT id, chauffeur_id FROM journee WHERE date_travail = ? AND tracteur_id = ?');
            $q->execute([$jour, $data['tracteur_id']]);
            $jt = $q->fetch();
            $q = $this->db->prepare('SELECT id, tracteur_id FROM journee WHERE date_travail = ? AND chauffeur_id = ?');
            $q->execute([$jour, $data['chauffeur_id']]);
            $jc = $q->fetch();
            if ($jt && (int)$jt['chauffeur_id'] !== $data['chauffeur_id']) {
                throw new RuntimeException('Ce tracteur est déjà affecté à un autre chauffeur ce jour-là.');
            }
            if ($jc && (int)$jc['tracteur_id'] !== $data['tracteur_id']) {
                throw new RuntimeException('Ce chauffeur est déjà affecté à un autre tracteur ce jour-là.');
            }
            if ($jt) {
                $journeeId = (int)$jt['id'];
            } else {
                $q = $this->db->prepare('INSERT INTO journee (date_travail, tracteur_id, chauffeur_id) VALUES (?, ?, ?)');
                $q->execute([$jour, $data['tracteur_id'], $data['chauffeur_id']]);
                $journeeId = (int)$this->db->lastInsertId();
            }
            $q = $this->db->prepare('INSERT INTO intervention (journee_id, parcelle_id, debut, fin, recette, gasoil) VALUES (?, ?, ?, ?, ?, ?)');
            $q->execute([$journeeId, $data['parcelle_id'], $data['debut'], $data['fin'], $data['recette'], $data['gasoil']]);
            $id = (int)$this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function recentes(int $limite = 10): array
    {
        $limite = max(1, min(50, $limite));
        return $this->db->query("SELECT i.id, i.debut AS date_debut, i.fin AS date_fin, p.surface_hectares AS hectares, p.nom AS parcelle, i.recette, i.gasoil, t.immatriculation AS tracteur, c.nom AS chauffeur FROM intervention i JOIN journee j ON j.id=i.journee_id JOIN parcelle p ON p.id=i.parcelle_id JOIN tracteur t ON t.id=j.tracteur_id JOIN chauffeur c ON c.id=j.chauffeur_id ORDER BY i.debut DESC, i.id DESC LIMIT {$limite}")->fetchAll();
    }

    public function journalier(string $date): array
    {
        $q = $this->db->prepare('SELECT j.id AS journee_id, j.date_travail AS date_jour, t.immatriculation AS tracteur, c.nom AS chauffeur, SUM(p.surface_hectares) AS hectares, SUM(i.recette) AS recette, SUM(i.gasoil) AS gasoil, SUM(i.recette-i.gasoil) AS benefice FROM intervention i JOIN journee j ON j.id=i.journee_id JOIN tracteur t ON t.id=j.tracteur_id JOIN chauffeur c ON c.id=j.chauffeur_id JOIN parcelle p ON p.id=i.parcelle_id WHERE j.date_travail=? GROUP BY j.id, j.date_travail, t.immatriculation, c.nom ORDER BY t.immatriculation');
        $q->execute([$date]); return $q->fetchAll();
    }

    public function beneficeParTracteur(): array
    {
        return $this->db->query('SELECT t.immatriculation AS tracteur, SUM(p.surface_hectares) AS hectares_total, SUM(i.recette) AS recette_totale, SUM(i.gasoil) AS gasoil_total, SUM(i.recette-i.gasoil) AS benefice_total FROM intervention i JOIN journee j ON j.id=i.journee_id JOIN tracteur t ON t.id=j.tracteur_id JOIN parcelle p ON p.id=i.parcelle_id GROUP BY t.id,t.immatriculation ORDER BY t.immatriculation')->fetchAll();
    }

    public function beneficeParJour(): array
    {
        return $this->db->query('SELECT j.date_travail AS jour, SUM(p.surface_hectares) AS hectares, SUM(i.recette) AS recette_totale, SUM(i.gasoil) AS gasoil_total, SUM(i.recette-i.gasoil) AS benefice_total FROM intervention i JOIN journee j ON j.id=i.journee_id JOIN parcelle p ON p.id=i.parcelle_id GROUP BY j.date_travail ORDER BY j.date_travail')->fetchAll();
    }

    public function plusRentables(string $date): array
    {
        $q = $this->db->prepare('SELECT i.id, j.date_travail AS date_jour, t.immatriculation AS tracteur, c.nom AS chauffeur, p.surface_hectares AS hectares, i.recette-i.gasoil AS benefice FROM intervention i JOIN journee j ON j.id=i.journee_id JOIN tracteur t ON t.id=j.tracteur_id JOIN chauffeur c ON c.id=j.chauffeur_id JOIN parcelle p ON p.id=i.parcelle_id WHERE j.date_travail=? AND i.recette-i.gasoil=(SELECT MAX(i2.recette-i2.gasoil) FROM intervention i2 JOIN journee j2 ON j2.id=i2.journee_id WHERE j2.date_travail=j.date_travail) ORDER BY i.id');
        $q->execute([$date]); return $q->fetchAll();
    }
}
