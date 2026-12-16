<?php

namespace App\Controllers;

use App\Models\SalaireModel;
use Flight;

class SalaireController
{
    public function index(): void
    {
        $date = (string) ($_GET['date'] ?? '2026-12-01');

        if (!$this->dateValide($date)) {
            $date = '2026-12-01';
        }

        $model = new SalaireModel(Flight::db());

        Flight::render('salaires', [
            'date' => $date,
            'calculs' => $model->calculs($date),
            'historique' => $model->historique($date),
            'parametres' => $model->parametres($date),
            'tracteurs' => $model->tracteurs(),
        ]);
    }

    public function valider(): void
    {
        $date = (string) ($_POST['date'] ?? '');

        if (!$this->dateValide($date)) {
            setFlash('error', 'Date invalide.');
            Flight::redirect('/salaires');
            return;
        }

        $model = new SalaireModel(Flight::db());
        $ajoutes = $model->valider($date);

        if ($ajoutes > 0) {
            setFlash(
                'success',
                $ajoutes . ' salaire(s) validé(s). Les valeurs sont maintenant figées.'
            );
        } else {
            setFlash(
                'info',
                'Aucun nouveau salaire : cette journée est déjà validée ou sans intervention.'
            );
        }

        Flight::redirect('/salaires?date=' . urlencode($date));
    }

    public function updateTaux(): void
    {
        $faible = str_replace(',', '.', trim((string) ($_POST['taux_faible'] ?? '')));
        $fort = str_replace(',', '.', trim((string) ($_POST['taux_fort'] ?? '')));
        $date = (string) ($_POST['date'] ?? '2026-12-01');

        if (
            !$this->dateValide($date)
            || !is_numeric($faible)
            || !is_numeric($fort)
            || (float) $faible < 0
            || (float) $faible > 100
            || (float) $fort < 0
            || (float) $fort > 100
            || (float) $faible > (float) $fort
        ) {
            setFlash(
                'error',
                'Date ou taux invalide : utilisez une date valide et 0 ≤ taux faible ≤ taux fort ≤ 100.'
            );
        } else {
            $model = new SalaireModel(Flight::db());
            $model->updateTaux((float) $faible / 100, (float) $fort / 100, $date);
            setFlash(
                'success',
                'Taux modifiés pour les nouveaux calculs. Les salaires déjà validés restent inchangés.'
            );
        }

        Flight::redirect('/salaires?date=' . urlencode($date));
    }

    public function updateMinimum(string $id): void
    {
        $minimum = str_replace(',', '.', trim((string) ($_POST['recette_min'] ?? '')));
        $date = (string) ($_POST['date'] ?? '2026-12-01');

        if (
            (int) $id <= 0
            || !$this->dateValide($date)
            || !is_numeric($minimum)
            || (float) $minimum < 0
        ) {
            setFlash('error', 'Date ou recette minimum invalide.');
        } else {
            $model = new SalaireModel(Flight::db());
            $model->updateRecetteMin((int) $id, (float) $minimum);
            setFlash(
                'success',
                'Recette minimum modifiée pour les nouveaux calculs. Les anciens salaires restent figés.'
            );
        }

        Flight::redirect('/salaires?date=' . urlencode($date));
    }

    private function dateValide(string $date): bool
    {
        $objet = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $erreurs = \DateTimeImmutable::getLastErrors();

        return $objet !== false
            && ($erreurs === false || ($erreurs['warning_count'] === 0 && $erreurs['error_count'] === 0))
            && $objet->format('Y-m-d') === $date;
    }
}