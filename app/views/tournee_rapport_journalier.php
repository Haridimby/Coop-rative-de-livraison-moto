<?php
$date ??= '';
$report ??= [];
$errors ??= [];
$databaseError ??= null;
ob_start();
?>
<h1>Rapport journalier des tournées</h1>
<p><a href="/">&larr; Retour à la saisie</a></p>
<form action="/tournees/journalieres" method="get">
  <label for="date">Filtrer par jour (optionnel) :</label>
  <input type="date" id="date" name="date" value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>">
  <button type="submit">Afficher</button>
</form>
<?php foreach ($errors as $error): ?>
  <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endforeach; ?>
<?php if (!empty($databaseError)): ?>
  <p role="alert"><?= htmlspecialchars($databaseError, ENT_QUOTES, 'UTF-8') ?></p>
<?php elseif ($report === []): ?>
  <p>Aucune tournée trouvée pour cette période.</p>
<?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Jour</th>
        <th>Moto</th>
        <th>Livreur</th>
        <th>Kilomètres effectués</th>
        <th>Recette</th>
        <th>Carburant</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($report as $tour): ?>
        <tr>
          <td><?= htmlspecialchars($tour['jour'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($tour['num_moto'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($tour['nom_livreur'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars((string) $tour['kilometres_effectues'], ENT_QUOTES, 'UTF-8') ?> km</td>
          <td><?= htmlspecialchars((string) $tour['recette_livraison'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars((string) $tour['montant_carburant'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
