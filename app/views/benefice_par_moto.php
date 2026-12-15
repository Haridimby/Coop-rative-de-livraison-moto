<?php
$report ??= [];
$databaseError ??= null;
ob_start();
?>
<h1>Bénéfice total par moto</h1>
<p><a href="/">&larr; Retour à la saisie</a></p>
<p>Le bénéfice est calculé ainsi : recette totale − carburant total.</p>
<?php if (!empty($databaseError)): ?>
  <p role="alert"><?= htmlspecialchars($databaseError, ENT_QUOTES, 'UTF-8') ?></p>
<?php elseif ($report === []): ?>
  <p>Aucune moto n’est enregistrée.</p>
<?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Moto</th>
        <th>Recettes totales</th>
        <th>Carburant total</th>
        <th>Bénéfice total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($report as $moto): ?>
        <tr>
          <td><?= htmlspecialchars($moto['num_moto'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars((string) $moto['total_recettes'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars((string) $moto['total_carburant'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars((string) $moto['benefice_total'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
