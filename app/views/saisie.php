<?php ob_start(); ?>

<h1>Saisie d'une intervention</h1>
<p class="muted">
    Le couple tracteur/chauffeur est verrouillé pour la journée.
    Une intervention doit commencer et se terminer le même jour.
</p>

<?php if ($errors !== []): ?>
    <div class="alert error">
        <strong>Correction nécessaire :</strong>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="/interventions" class="card">
    <div class="form-grid">
        <label>
            Tracteur
            <select name="tracteur_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($options['tracteurs'] as $tracteur): ?>
                    <option
                        value="<?= e($tracteur['id']) ?>"
                        <?= (string) ($old['tracteur_id'] ?? '') === (string) $tracteur['id'] ? 'selected' : '' ?>
                    >
                        <?= e($tracteur['immatriculation']) ?>
                        — min. <?= money($tracteur['recette_minimum']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Chauffeur
            <select name="chauffeur_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($options['chauffeurs'] as $chauffeur): ?>
                    <option
                        value="<?= e($chauffeur['id']) ?>"
                        <?= (string) ($old['chauffeur_id'] ?? '') === (string) $chauffeur['id'] ? 'selected' : '' ?>
                    >
                        <?= e($chauffeur['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Parcelle
            <select name="parcelle_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($options['parcelles'] as $parcelle): ?>
                    <option value="<?= e($parcelle['id']) ?>" <?= (string)($old['parcelle_id'] ?? '') === (string)$parcelle['id'] ? 'selected' : '' ?>>
                        <?= e($parcelle['nom']) ?> — <?= numberFr($parcelle['surface_hectares']) ?> ha
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Début
            <input
                type="datetime-local"
                name="date_debut"
                value="<?= e($old['date_debut'] ?? '2026-12-01T08:00') ?>"
                required
            >
        </label>

        <label>
            Fin
            <input
                type="datetime-local"
                name="date_fin"
                value="<?= e($old['date_fin'] ?? '2026-12-01T10:00') ?>"
                required
            >
        </label>

        <label>
            Recette (Ar)
            <input
                type="number"
                name="recette"
                min="0"
                step="0.01"
                value="<?= e($old['recette'] ?? '') ?>"
                required
            >
        </label>

        <label>
            Gasoil (Ar)
            <input
                type="number"
                name="gasoil"
                min="0"
                step="0.01"
                value="<?= e($old['gasoil'] ?? '') ?>"
                required
            >
        </label>
    </div>

    <button type="submit">Enregistrer l'intervention</button>
</form>

<section class="card">
    <h2>Dernières interventions</h2>
    <?php if ($recentes === []): ?>
        <p>Aucune intervention enregistrée.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Début</th>
                <th>Tracteur</th>
                <th>Chauffeur</th>
                <th>Hectares</th>
                <th>Recette</th>
                <th>Gasoil</th>
                <th>Bénéfice</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($recentes as $intervention): ?>
                <tr>
                    <td><?= e(date('d/m/Y H:i', strtotime($intervention['date_debut']))) ?></td>
                    <td><?= e($intervention['tracteur']) ?></td>
                    <td><?= e($intervention['chauffeur']) ?></td>
                    <td><?= numberFr($intervention['hectares']) ?></td>
                    <td><?= money($intervention['recette']) ?></td>
                    <td><?= money($intervention['gasoil']) ?></td>
                    <td><?= money($intervention['recette'] - $intervention['gasoil']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php
$content = ob_get_clean();
$title = 'Saisie – Coopérative de tracteurs';
include __DIR__ . '/layout.php';