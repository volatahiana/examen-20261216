<?php

namespace App\Controllers;

use App\Models\InterventionModel;
use App\Models\PanneModel;
use Flight;
use RuntimeException;

class InterventionController
{
    public function create(): void
    {
        $model = new InterventionModel(Flight::db());

        Flight::render('saisie', [
            'options' => $model->options(),
            'recentes' => $model->recentes(),
            'old' => [],
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        $old = [
            'tracteur_id' => trim((string) ($_POST['tracteur_id'] ?? '')),
            'chauffeur_id' => trim((string) ($_POST['chauffeur_id'] ?? '')),
            'date_debut' => trim((string) ($_POST['date_debut'] ?? '')),
            'date_fin' => trim((string) ($_POST['date_fin'] ?? '')),
            'parcelle_id' => trim((string) ($_POST['parcelle_id'] ?? '')),
            'recette' => trim((string) ($_POST['recette'] ?? '')),
            'gasoil' => trim((string) ($_POST['gasoil'] ?? '')),
        ];

        $errors = [];

        foreach ($old as $value) {
            if ($value === '') {
                $errors[] = 'Tous les champs sont obligatoires.';
                break;
            }
        }

        if ((int) $old['tracteur_id'] <= 0 || (int) $old['chauffeur_id'] <= 0) {
            $errors[] = 'Sélectionnez un tracteur et un chauffeur.';
        }

        if ((int) $old['parcelle_id'] <= 0) {
            $errors[] = 'Sélectionnez une parcelle.';
        }

        if (!is_numeric($old['recette']) || (float) $old['recette'] < 0) {
            $errors[] = 'La recette doit être un nombre positif ou nul.';
        }

        if (!is_numeric($old['gasoil']) || (float) $old['gasoil'] < 0) {
            $errors[] = 'Le gasoil doit être un nombre positif ou nul.';
        }

        $debut = strtotime($old['date_debut']);
        $fin = strtotime($old['date_fin']);

        if ($debut === false || $fin === false) {
            $errors[] = 'Les dates saisies sont invalides.';
        } elseif ($fin <= $debut) {
            $errors[] = 'La date de fin doit être après la date de début.';
        } elseif (date('Y-m-d', $debut) !== date('Y-m-d', $fin)) {
            $errors[] = 'Une intervention doit commencer et finir le même jour.';
        }

        if ($errors !== []) {
            $this->renderForm($old, $errors);
            return;
        }

        $model = new InterventionModel(Flight::db());

        try {
            $model->create([
                'tracteur_id' => (int) $old['tracteur_id'],
                'chauffeur_id' => (int) $old['chauffeur_id'],
                'debut' => date('Y-m-d H:i:s', $debut),
                'fin' => date('Y-m-d H:i:s', $fin),
                'parcelle_id' => (int) $old['parcelle_id'],
                'recette' => (float) $old['recette'],
                'gasoil' => (float) $old['gasoil'],
            ]);
        } catch (RuntimeException $exception) {
            $this->renderForm($old, [$exception->getMessage()]);
            return;
        }

        setFlash('success', 'Intervention enregistrée.');
        Flight::redirect(
            '/journalier?date=' . date('Y-m-d', $debut) . '&annee=' . date('Y', $debut)
        );
    }

    public function journalier(): void
    {
        $date = (string) ($_GET['date'] ?? '2026-12-01');
        $annee = (int) ($_GET['annee'] ?? 2026);

        if (!$this->dateValide($date)) {
            $date = '2026-12-01';
        }

        $annee = max(2000, min(2100, $annee));

        $interventionModel = new InterventionModel(Flight::db());
        $panneModel = new PanneModel(Flight::db());

        Flight::render('journalier', [
            'date' => $date,
            'annee' => $annee,
            'lignes' => $interventionModel->journalier($date),
            'parTracteur' => $interventionModel->beneficeParTracteur(),
            'parJour' => $interventionModel->beneficeParJour(),
            'plusRentables' => $interventionModel->plusRentables($date),
            'disponibles' => $panneModel->disponibles($date),
            'pannes' => $panneModel->all(),
            'tauxPannes' => $panneModel->tauxMensuel($annee),
            'options' => $interventionModel->options(),
        ]);
    }

    public function storePanne(): void
    {
        $tracteurId = (int) ($_POST['tracteur_id'] ?? 0);
        $dateDebut = trim((string) ($_POST['date_debut'] ?? ''));
        $dateFin = trim((string) ($_POST['date_fin'] ?? ''));
        $motif = trim((string) ($_POST['motif'] ?? ''));
        $dateRetour = trim((string) ($_POST['date_retour'] ?? '2026-12-01'));
        $anneeRetour = (int) ($_POST['annee_retour'] ?? 2026);

        $model = new PanneModel(Flight::db());

        if (
            $tracteurId <= 0
            || !$this->dateValide($dateDebut)
            || $dateFin === ''
            || !$this->dateValide($dateFin)
            || $dateFin < $dateDebut
        ) {
            setFlash('error', 'Période de panne invalide.');
        } elseif ($model->chevauche(
            $tracteurId,
            $dateDebut,
            $dateFin !== '' ? $dateFin : null
        )) {
            setFlash(
                'error',
                'Cette période chevauche une panne déjà enregistrée pour ce tracteur.'
            );
        } else {
            $model->create([
                'tracteur_id' => $tracteurId,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin !== '' ? $dateFin : null,
                'motif' => $motif !== '' ? $motif : null,
            ]);
            setFlash('success', 'Panne enregistrée.');
            $dateRetour = $dateDebut;
            $anneeRetour = (int) substr($dateDebut, 0, 4);
        }

        Flight::redirect(
            '/journalier?date=' . urlencode($dateRetour)
            . '&annee=' . $anneeRetour
        );
    }

    private function renderForm(array $old, array $errors): void
    {
        $model = new InterventionModel(Flight::db());

        Flight::render('saisie', [
            'options' => $model->options(),
            'recentes' => $model->recentes(),
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    private function dateValide(string $date): bool
    {
        $objet = \DateTime::createFromFormat('Y-m-d', $date);

        return $objet !== false && $objet->format('Y-m-d') === $date;
    }
}