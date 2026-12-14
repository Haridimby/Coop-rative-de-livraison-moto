<?php ob_start(); ?>
<p><a href="/">&larr; Retour à la liste</a></p>
<h1>Saisir une tournée</h1>
<?php if (!empty($success)): ?>
  <p role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<p>Une tournée utilise une seule moto du début à la fin.</p>
<form action="/tournee/nouvelle" method="post">
  <div>
    <label for="debut_date">Date et heure de début :</label>
    <input type="datetime-local" id="debut_date" name="debut_date" value="<?= htmlspecialchars($values['debut_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
    <?php if (isset($errors['debut_date'])): ?>
      <span><?= htmlspecialchars($errors['debut_date'], ENT_QUOTES, 'UTF-8') ?></span>
    <?php endif; ?>
  </div>
  <div>
    <label for="fin_date">Date et heure de fin :</label>
    <input type="datetime-local" id="fin_date" name="fin_date" value="<?= htmlspecialchars($values['fin_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
    <?php if (isset($errors['fin_date'])): ?>
      <span><?= htmlspecialchars($errors['fin_date'], ENT_QUOTES, 'UTF-8') ?></span>
    <?php endif; ?>
  </div>
  <div>
    <label for="recette_livraison">Montant de la recette (frais de livraison encaissés) :</label>
    <input type="number" id="recette_livraison" name="recette_livraison" min="0" step="0.01" value="<?= htmlspecialchars($values['recette_livraison'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
  </div>
  <div>
    <label for="montant_carburant">Montant du carburant :</label>
    <input type="number" id="montant_carburant" name="montant_carburant" min="0" step="0.01" value="<?= htmlspecialchars($values['montant_carburant'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
  </div>
  <button type="submit">Vérifier la tournée</button>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
