<?php ob_start(); ?>
<h1>Nouvelle intervention</h1>

<?php if ($errors !== []): ?>
<div class="flash error" role="alert">
  <ul>
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<form method="post" action="/interventions">
  <label>
    Tracteur
    <select name="tracteur_id" required>
      <option value="">Choisir…</option>
      <?php foreach ($options['tracteurs'] as $tracteur): ?>
        <option value="<?= (int) $tracteur['id'] ?>"
          <?= (string) ($old['tracteur_id'] ?? '') === (string) $tracteur['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($tracteur['immatriculation']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>
    Chauffeur
    <select name="chauffeur_id" required>
      <option value="">Choisir…</option>
      <?php foreach ($options['chauffeurs'] as $chauffeur): ?>
        <option value="<?= (int) $chauffeur['id'] ?>"
          <?= (string) ($old['chauffeur_id'] ?? '') === (string) $chauffeur['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($chauffeur['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>
    Parcelle
    <select name="parcelle_id" required>
      <option value="">Choisir…</option>
      <?php foreach ($options['parcelles'] as $parcelle): ?>
        <option value="<?= (int) $parcelle['id'] ?>"
          <?= (string) ($old['parcelle_id'] ?? '') === (string) $parcelle['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($parcelle['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>
    Début
    <input type="datetime-local" name="date_debut"
      value="<?= htmlspecialchars(str_replace(' ', 'T', (string) ($old['date_debut'] ?? ''))) ?>" required>
  </label>
  <label>
    Fin
    <input type="datetime-local" name="date_fin"
      value="<?= htmlspecialchars(str_replace(' ', 'T', (string) ($old['date_fin'] ?? ''))) ?>" required>
  </label>
  <label>
    Recette
    <input type="number" name="recette" min="0" step="1"
      value="<?= htmlspecialchars((string) ($old['recette'] ?? '')) ?>" required>
  </label>
  <label>
    Gasoil
    <input type="number" name="gasoil" min="0" step="1"
      value="<?= htmlspecialchars((string) ($old['gasoil'] ?? '')) ?>" required>
  </label>
  <button type="submit">Enregistrer</button>
</form>

<h2>Interventions récentes</h2>
<?php if ($recentes === []): ?>
  <p>Aucune intervention enregistrée.</p>
<?php else: ?>
<div style="overflow-x:auto">
<table>
  <thead>
    <tr>
      <th>Début</th><th>Tracteur</th><th>Chauffeur</th>
      <th>Parcelle</th><th>Recette</th><th>Gasoil</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($recentes as $intervention): ?>
    <tr>
      <td><?= htmlspecialchars($intervention['date_debut']) ?></td>
      <td><?= htmlspecialchars($intervention['tracteur']) ?></td>
      <td><?= htmlspecialchars($intervention['chauffeur']) ?></td>
      <td><?= htmlspecialchars($intervention['parcelle']) ?></td>
      <td><?= number_format((float) $intervention['recette'], 0, ',', ' ') ?></td>
      <td><?= number_format((float) $intervention['gasoil'], 0, ',', ' ') ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>

<p><a href="/journalier">Retour au journal</a></p>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
