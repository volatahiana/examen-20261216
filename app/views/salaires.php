<?php ob_start(); ?>

<h1>Salaire journalier des chauffeurs</h1>

<form method="get" action="/salaires" class="card actions">
    <label>
        Date de calcul
        <input type="date" name="date" value="<?= e($date) ?>" required>
    </label>
    <button type="submit">Afficher</button>
</form>

<section class="card">
    <h2>Calcul du <?= e(date('d/m/Y', strtotime($date))) ?></h2>
    <p>
        Taux actuels :
        <strong><?= numberFr($parametres['taux_bas'] * 100) ?> %</strong>
        si la recette est inférieure au minimum,
        <strong><?= numberFr($parametres['taux_haut'] * 100) ?> %</strong>
        si elle est supérieure ou égale.
    </p>

    <?php if ($calculs === []): ?>
        <p>Aucune intervention pour cette date.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Chauffeur</th>
                <th>Tracteur</th>
                <th>Recette du jour</th>
                <th>Minimum appliqué</th>
                <th>Taux</th>
                <th>Salaire calculé</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($calculs as $calcul): ?>
                <tr>
                    <td><?= e($calcul['chauffeur']) ?></td>
                    <td><?= e($calcul['tracteur']) ?></td>
                    <td><?= money($calcul['total_recette']) ?></td>
                    <td><?= money($calcul['recette_min']) ?></td>
                    <td><?= numberFr($calcul['taux_applique'] * 100) ?> %</td>
                    <td><strong><?= money($calcul['montant_salaire']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <form method="post" action="/salaires/valider"
              onsubmit="return confirm('Valider et figer les salaires de cette journée ?');">
            <input type="hidden" name="date" value="<?= e($date) ?>">
            <p>
                <button type="submit">Valider les salaires de la journée</button>
            </p>
        </form>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Salaires déjà validés</h2>
    <?php if ($historique === []): ?>
        <p>Aucun salaire validé pour cette date.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Chauffeur</th>
                <th>Tracteur</th>
                <th>Recette enregistrée</th>
                <th>Minimum appliqué</th>
                <th>Taux appliqué</th>
                <th>Salaire figé</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($historique as $salaire): ?>
                <tr>
                    <td><?= e($salaire['chauffeur']) ?></td>
                    <td><?= e($salaire['tracteur']) ?></td>
                    <td><?= money($salaire['recette_totale']) ?></td>
                    <td><?= money($salaire['minimum_applique']) ?></td>
                    <td><?= numberFr($salaire['taux_applique'] * 100) ?> %</td>
                    <td><strong><?= money($salaire['montant']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p class="muted small">
            Ces lignes sont historiques : modifier les taux ou les minimums
            ne les recalcule pas.
        </p>
    <?php endif; ?>
</section>

<div class="grid">
    <section class="card">
        <h2>Modifier les pourcentages</h2>
        <form method="post" action="/parametres/taux">
            <input type="hidden" name="date" value="<?= e($date) ?>">
            <label>
                Taux si le minimum n'est pas atteint (%)
                <input
                    type="number"
                    name="taux_faible"
                    min="0"
                    max="100"
                    step="0.01"
                    value="<?= e($parametres['taux_bas'] * 100) ?>"
                    required
                >
            </label>
            <label>
                Taux si le minimum est atteint (%)
                <input
                    type="number"
                    name="taux_fort"
                    min="0"
                    max="100"
                    step="0.01"
                    value="<?= e($parametres['taux_haut'] * 100) ?>"
                    required
                >
            </label>
            <button type="submit">Modifier les taux</button>
        </form>
    </section>

    <section class="card">
        <h2>Modifier la recette minimum</h2>
        <?php foreach ($tracteurs as $tracteur): ?>
            <form method="post" action="/parametres/tracteurs/<?= e($tracteur['id']) ?>">
                <input type="hidden" name="date" value="<?= e($date) ?>">
                <label>
                    <?= e($tracteur['code']) ?> (Ar)
                    <input
                        type="number"
                        name="recette_min"
                        min="0"
                        step="0.01"
                        value="<?= e($tracteur['recette_min']) ?>"
                        required
                    >
                </label>
                <p><button type="submit" class="secondary">Enregistrer</button></p>
            </form>
        <?php endforeach; ?>
    </section>
</div>

<section class="card">
    <h2>Conservation des anciens salaires</h2>
    <p>
        Le bouton de validation enregistre dans
        <code>salaire_journalier</code> la recette, le minimum, le taux
        et le salaire calculé. La contrainte d'unicité et
        <code>INSERT OR IGNORE</code> empêchent d'écraser une journée
        déjà validée.
    </p>
</section>

<?php
$content = ob_get_clean();
$title = 'Salaires – Coopérative de tracteurs';
include __DIR__ . '/layout.php';