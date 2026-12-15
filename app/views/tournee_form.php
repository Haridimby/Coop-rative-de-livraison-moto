<?php
$values ??= [];
$errors ??= [];
$livreurs ??= [];
$motos ??= [];
$distances ??= [];
$databaseError ??= null;
$success ??= null;
ob_start();
?>
<h1>Saisir une tournée</h1>
<p><a href="/tournees/journalieres">Voir le rapport journalier</a></p>
<p><a href="/benefices/motos">Voir le bénéfice total par moto</a></p>
<?php if (!empty($success)): ?>
  <p role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if (!empty($databaseError)): ?>
  <p role="alert"><?= htmlspecialchars($databaseError, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if (empty($databaseError) && (empty($livreurs) || empty($motos) || empty($distances))): ?>
  <p role="alert">Ajoutez au moins un livreur, une moto et une distance dépôt/zone dans la base avant d’enregistrer une tournée.</p>
<?php endif; ?>
<?php if (isset($errors['general'])): ?>
  <p role="alert"><?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<p>Une tournée utilise une seule moto du début à la fin.</p>
<form action="/tournee/nouvelle" method="post">
  <div>
    <label for="id_livreur">Livreur :</label>
    <select id="id_livreur" name="id_livreur" required>
      <option value="">Choisir un livreur</option>
      <?php foreach ($livreurs as $livreur): ?>
        <option value="<?= (int) $livreur['id_livreur'] ?>" <?= ($values['id_livreur'] ?? '') === (string) $livreur['id_livreur'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($livreur['nom_livreur'], ENT_QUOTES, 'UTF-8') ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errors['id_livreur'])): ?>
      <span><?= htmlspecialchars($errors['id_livreur'], ENT_QUOTES, 'UTF-8') ?></span>
    <?php endif; ?>
  </div>
  <div>
    <label for="id_moto">Moto utilisée pendant toute la tournée :</label>
    <select id="id_moto" name="id_moto" required>
      <option value="">Choisir une moto</option>
      <?php foreach ($motos as $moto): ?>
        <option value="<?= (int) $moto['id_moto'] ?>" <?= ($values['id_moto'] ?? '') === (string) $moto['id_moto'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($moto['num_moto'], ENT_QUOTES, 'UTF-8') ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errors['id_moto'])): ?>
      <span><?= htmlspecialchars($errors['id_moto'], ENT_QUOTES, 'UTF-8') ?></span>
    <?php endif; ?>
  </div>
  <div>
    <label for="id_distance_tournees">Dépôt et zone :</label>
    <select id="id_distance_tournees" name="id_distance_tournees" required>
      <option value="">Choisir un dépôt et une zone</option>
      <?php foreach ($distances as $distance): ?>
        <option value="<?= (int) $distance['id_distance_tournees'] ?>" <?= ($values['id_distance_tournees'] ?? '') === (string) $distance['id_distance_tournees'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($distance['depot_depart'] . ' — ' . $distance['zone_livraison'] . ' (' . $distance['distance'] . ' km aller)', ENT_QUOTES, 'UTF-8') ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errors['id_distance_tournees'])): ?>
      <span><?= htmlspecialchars($errors['id_distance_tournees'], ENT_QUOTES, 'UTF-8') ?></span>
    <?php endif; ?>
  </div>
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
  <button type="submit" <?= empty($livreurs) || empty($motos) || empty($distances) || !empty($databaseError) ? 'disabled' : '' ?>>
    Enregistrer la tournée
  </button>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
