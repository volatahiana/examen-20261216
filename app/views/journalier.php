<?php
$tables = [
    [
        'title' => 'Journal du jour',
        'rows' => $lignes,
        'columns' => [
            'tracteur' => 'Tracteur',
            'chauffeur' => 'Chauffeur',
            'hectares' => 'Surface (ha)',
            'recette' => 'Recette',
            'gasoil' => 'Gasoil',
            'benefice' => 'Bénéfice',
        ],
    ],
    [
        'title' => 'Totaux par tracteur',
        'rows' => $parTracteur,
        'columns' => [
            'tracteur' => 'Tracteur',
            'hectares_total' => 'Surface (ha)',
            'recette_totale' => 'Recette',
            'gasoil_total' => 'Gasoil',
            'benefice_total' => 'Bénéfice',
        ],
    ],
    [
        'title' => 'Totaux par jour',
        'rows' => $parJour,
        'columns' => [
            'jour' => 'Date',
            'hectares' => 'Surface (ha)',
            'recette_totale' => 'Recette',
            'gasoil_total' => 'Gasoil',
            'benefice_total' => 'Bénéfice',
        ],
    ],
    [
        'title' => 'Interventions les plus rentables ce jour',
        'rows' => $plusRentables,
        'columns' => [
            'tracteur' => 'Tracteur',
            'chauffeur' => 'Chauffeur',
            'hectares' => 'Surface (ha)',
            'benefice' => 'Bénéfice',
        ],
    ],
    [
        'title' => 'Tracteurs disponibles',
        'rows' => $disponibles,
        'columns' => ['code' => 'Tracteur'],
    ],
    [
        'title' => 'Pannes enregistrées',
        'rows' => $pannes,
        'columns' => [
            'tracteur' => 'Tracteur',
            'date_debut' => 'Début',
            'date_fin' => 'Fin',
        ],
    ],
    [
        'title' => 'Taux de panne par mois',
        'rows' => $tauxPannes,
        'columns' => [
            'tracteur' => 'Tracteur',
            'mois' => 'Mois',
            'jours_panne' => 'Jours de panne',
            'taux_panne_pourcentage' => 'Taux de panne',
        ],
    ],
];
ob_start();
?>
<h1>Journal de la coopérative</h1>

<form method="get" action="/journalier">
  <label>
    Date
    <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
  </label>
  <label>
    Année des statistiques de panne
    <input type="number" name="annee" min="2000" max="2100"
      value="<?= (int) $annee ?>" required>
  </label>
  <button type="submit">Afficher</button>
</form>

<p><a href="/interventions/nouvelle">Saisir une intervention</a></p>

<?php foreach ($tables as $table): ?>
<section>
  <h2><?= htmlspecialchars($table['title']) ?></h2>
  <?php if ($table['rows'] === []): ?>
    <p>Aucune donnée.</p>
  <?php else: ?>
  <div style="overflow-x:auto">
  <table>
    <thead>
      <tr>
        <?php foreach ($table['columns'] as $label): ?>
          <th><?= htmlspecialchars($label) ?></th>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($table['rows'] as $row): ?>
      <tr>
        <?php foreach ($table['columns'] as $key => $_label): ?>
          <?php
          $value = $row[$key] ?? '';
          if (in_array($key, [
              'recette', 'gasoil', 'benefice', 'recette_totale',
              'gasoil_total', 'benefice_total',
          ], true)) {
              $value = number_format((float) $value, 0, ',', ' ');
          } elseif (in_array($key, ['hectares', 'hectares_total'], true)) {
              $value = number_format((float) $value, 1, ',', ' ');
          } elseif ($key === 'taux_panne_pourcentage') {
              $value = number_format((float) $value, 2, ',', ' ') . ' %';
          }
          ?>
          <td><?= htmlspecialchars((string) $value) ?></td>
        <?php endforeach; ?>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
</section>
<?php endforeach; ?>

<section>
  <h2>Enregistrer une panne</h2>
  <form method="post" action="/pannes">
    <input type="hidden" name="date_retour" value="<?= htmlspecialchars($date) ?>">
    <input type="hidden" name="annee_retour" value="<?= (int) $annee ?>">
    <label>
      Tracteur
      <select name="tracteur_id" required>
        <option value="">Choisir…</option>
        <?php foreach ($options['tracteurs'] as $tracteur): ?>
          <option value="<?= (int) $tracteur['id'] ?>">
            <?= htmlspecialchars($tracteur['immatriculation']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>
      Date de début
      <input type="date" name="date_debut" required>
    </label>
    <label>
      Date de fin
      <input type="date" name="date_fin" required>
    </label>
    <button type="submit">Enregistrer la panne</button>
  </form>
</section>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
