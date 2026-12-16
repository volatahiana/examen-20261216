<?php ob_start(); ?>
<h1>Salaires journaliers</h1>

<form method="get" action="/salaires">
  <label>
    Date de travail
    <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
  </label>
  <button type="submit">Afficher</button>
</form>

<h2>Taux applicables</h2>
<?php if ($parametres === []): ?>
  <p>Aucun taux n’est défini pour cette date.</p>
<?php else: ?>
  <p>
    Taux faible : <?= number_format((float) $parametres['taux_bas'] * 100, 2, ',', ' ') ?> % —
    Taux fort : <?= number_format((float) $parametres['taux_haut'] * 100, 2, ',', ' ') ?> %
  </p>
<?php endif; ?>
<form method="post" action="/salaires/taux">
  <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
  <label>
    Taux faible (%)
    <input type="number" name="taux_faible" min="0" max="100" step="0.01"
      value="<?= isset($parametres['taux_bas']) ? htmlspecialchars((string) ((float) $parametres['taux_bas'] * 100)) : '' ?>"
      required>
  </label>
  <label>
    Taux fort (%)
    <input type="number" name="taux_fort" min="0" max="100" step="0.01"
      value="<?= isset($parametres['taux_haut']) ? htmlspecialchars((string) ((float) $parametres['taux_haut'] * 100)) : '' ?>"
      required>
  </label>
  <button type="submit">Enregistrer les taux</button>
</form>

<h2>Recette minimale par tracteur</h2>
<table>
  <thead><tr><th>Tracteur</th><th>Recette minimale</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($tracteurs as $tracteur): ?>
    <tr>
      <td><?= htmlspecialchars($tracteur['code']) ?></td>
      <td>
        <form method="post" action="/salaires/tracteurs/<?= (int) $tracteur['id'] ?>/minimum">
          <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
          <label>
            <span class="visually-hidden">Recette minimale</span>
            <input type="number" name="recette_min" min="0" step="1"
              value="<?= htmlspecialchars((string) $tracteur['recette_min']) ?>" required>
          </label>
          <button type="submit">Modifier</button>
        </form>
      </td>
      <td></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<h2>Calculs pour le <?= htmlspecialchars($date) ?></h2>
<?php if ($calculs === []): ?>
  <p>Aucun salaire à calculer pour cette date.</p>
<?php else: ?>
<table>
  <thead>
    <tr>
      <th>Chauffeur</th><th>Tracteur</th><th>Recette</th>
      <th>Minimum</th><th>Taux</th><th>Salaire</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($calculs as $calcul): ?>
    <tr>
      <td><?= htmlspecialchars($calcul['chauffeur']) ?></td>
      <td><?= htmlspecialchars($calcul['tracteur']) ?></td>
      <td><?= number_format((float) $calcul['total_recette'], 0, ',', ' ') ?></td>
      <td><?= number_format((float) $calcul['recette_min'], 0, ',', ' ') ?></td>
      <td><?= number_format((float) $calcul['taux_applique'] * 100, 2, ',', ' ') ?> %</td>
      <td><?= number_format((float) $calcul['montant_salaire'], 0, ',', ' ') ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<form method="post" action="/salaires/valider">
  <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
  <button type="submit">Valider et figer ces salaires</button>
</form>
<?php endif; ?>

<h2>Salaires déjà validés</h2>
<?php if ($historique === []): ?>
  <p>Aucun salaire validé pour cette date.</p>
<?php else: ?>
<table>
  <thead>
    <tr>
      <th>Chauffeur</th><th>Tracteur</th><th>Recette</th>
      <th>Minimum appliqué</th><th>Taux appliqué</th><th>Montant</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($historique as $salaire): ?>
    <tr>
      <td><?= htmlspecialchars($salaire['chauffeur']) ?></td>
      <td><?= htmlspecialchars($salaire['tracteur']) ?></td>
      <td><?= number_format((float) $salaire['recette_totale'], 0, ',', ' ') ?></td>
      <td><?= number_format((float) $salaire['minimum_applique'], 0, ',', ' ') ?></td>
      <td><?= number_format((float) $salaire['taux_applique'] * 100, 2, ',', ' ') ?> %</td>
      <td><?= number_format((float) $salaire['montant_salaire'], 0, ',', ' ') ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
