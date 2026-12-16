<?php ob_start(); ?>

<h1>Liste journalière et pannes</h1>

<form method="get" action="/journalier" class="card actions">
    <label>
        Date d'activité et de disponibilité
        <input type="date" name="date" value="<?= e($date) ?>" required>
    </label>
    <label>
        Année du taux de pannes
        <input type="number" name="annee" min="2000" max="2100" value="<?= e($annee) ?>" required>
    </label>
    <button type="submit">Afficher</button>
</form>

<section class="card">
    <h2>Activité du <?= e(date('d/m/Y', strtotime($date))) ?></h2>
    <?php if ($lignes === []): ?>
        <p>Aucune intervention pour cette date.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Tracteur</th>
                <th>Chauffeur</th>
                <th>Hectares</th>
                <th>Recette</th>
                <th>Gasoil</th>
                <th>Bénéfice</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($lignes as $ligne): ?>
                <tr>
                    <td><?= e($ligne['tracteur']) ?></td>
                    <td><?= e($ligne['chauffeur']) ?></td>
                    <td><?= numberFr($ligne['hectares']) ?></td>
                    <td><?= money($ligne['recette']) ?></td>
                    <td><?= money($ligne['gasoil']) ?></td>
                    <td><?= money($ligne['benefice']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr>
                <td colspan="2">Total du jour</td>
                <td><?= numberFr(array_sum(array_column($lignes, 'hectares'))) ?></td>
                <td><?= money(array_sum(array_column($lignes, 'recette'))) ?></td>
                <td><?= money(array_sum(array_column($lignes, 'gasoil'))) ?></td>
                <td><?= money(array_sum(array_column($lignes, 'benefice'))) ?></td>
            </tr>
            </tfoot>
        </table>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Intervention(s) la/les plus rentable(s) du jour</h2>
    <?php if ($plusRentables === []): ?>
        <p>Aucune intervention pour cette date.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>N°</th>
                <th>Tracteur</th>
                <th>Chauffeur</th>
                <th>Hectares</th>
                <th>Bénéfice</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($plusRentables as $ligne): ?>
                <tr>
                    <td><?= e($ligne['id']) ?></td>
                    <td><?= e($ligne['tracteur']) ?></td>
                    <td><?= e($ligne['chauffeur']) ?></td>
                    <td><?= numberFr($ligne['hectares']) ?></td>
                    <td><strong><?= money($ligne['benefice']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<div class="grid">
    <section class="card">
        <h2>Bénéfice total par tracteur</h2>
        <table>
            <thead>
            <tr>
                <th>Tracteur</th>
                <th>Hectares</th>
                <th>Recette</th>
                <th>Gasoil</th>
                <th>Bénéfice</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($parTracteur as $ligne): ?>
                <tr>
                    <td><?= e($ligne['tracteur']) ?></td>
                    <td><?= numberFr($ligne['hectares_total']) ?></td>
                    <td><?= money($ligne['recette_totale']) ?></td>
                    <td><?= money($ligne['gasoil_total']) ?></td>
                    <td><strong><?= money($ligne['benefice_total']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="card">
        <h2>Bénéfice total par jour</h2>
        <table>
            <thead>
            <tr>
                <th>Jour</th>
                <th>Recette</th>
                <th>Gasoil</th>
                <th>Bénéfice</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($parJour as $ligne): ?>
                <tr>
                    <td><?= e(date('d/m/Y', strtotime($ligne['jour']))) ?></td>
                    <td><?= money($ligne['recette_totale']) ?></td>
                    <td><?= money($ligne['gasoil_total']) ?></td>
                    <td><strong><?= money($ligne['benefice_total']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</div>

<section class="card">
    <h2>Tracteurs disponibles le <?= e(date('d/m/Y', strtotime($date))) ?></h2>
    <?php if ($disponibles === []): ?>
        <span class="badge unavailable">Aucun tracteur disponible</span>
    <?php else: ?>
        <?php foreach ($disponibles as $tracteur): ?>
            <span class="badge"><?= e($tracteur['code']) ?></span>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Noter une période de panne</h2>
    <form method="post" action="/pannes">
        <input type="hidden" name="date_retour" value="<?= e($date) ?>">
        <input type="hidden" name="annee_retour" value="<?= e($annee) ?>">
        <div class="form-grid">
            <label>
                Tracteur
                <select name="tracteur_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($options['tracteurs'] as $tracteur): ?>
                        <option value="<?= e($tracteur['id']) ?>">
                            <?= e($tracteur['code']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Date de début
                <input type="date" name="date_debut" value="<?= e($date) ?>" required>
            </label>
            <label>
                Date de fin
                <input type="date" name="date_fin" required>
            </label>
            <label>
                Motif
                <input type="text" name="motif" maxlength="255" placeholder="Panne moteur">
            </label>
        </div>
        <button type="submit">Enregistrer la panne</button>
    </form>

    <h3>Pannes enregistrées</h3>
    <?php if ($pannes === []): ?>
        <p>Aucune panne enregistrée.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Tracteur</th>
                <th>Début</th>
                <th>Fin</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($pannes as $panne): ?>
                <tr>
                    <td><?= e($panne['tracteur']) ?></td>
                    <td><?= e(date('d/m/Y', strtotime($panne['date_debut']))) ?></td>
                    <td>
                        <?= $panne['date_fin']
                            ? e(date('d/m/Y', strtotime($panne['date_fin'])))
                            : 'En cours' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Taux de pannes mensuel en <?= e($annee) ?></h2>
    <p class="muted">Taux = jours de panne / 22 jours de travail × 100.</p>
    <table>
        <thead>
        <tr>
            <th>Mois</th>
            <th>Tracteur</th>
            <th>Jours de panne</th>
            <th>Taux</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($tauxPannes as $ligne): ?>
            <tr>
                <td><?= e($ligne['mois']) ?></td>
                <td><?= e($ligne['tracteur']) ?></td>
                <td><?= e($ligne['jours_panne']) ?></td>
                <td><?= numberFr($ligne['taux_panne_pourcentage']) ?> %</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php
$content = ob_get_clean();
$title = 'Journalier – Coopérative de tracteurs';
include __DIR__ . '/layout.php';