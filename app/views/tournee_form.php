<?php ob_start(); ?>
<p><a href="/">&larr; Retour à la liste</a></p>
<h1>Saisir une tournée</h1>
<form>
  <div>
    <label for="debut_date">Date et heure de début :</label>
    <input type="datetime-local" id="debut_date" name="debut_date" required>
  </div>
  <div>
    <label for="fin_date">Date et heure de fin :</label>
    <input type="datetime-local" id="fin_date" name="fin_date" required>
  </div>
  <div>
    <label for="recette_livraison">Montant de la recette (frais de livraison encaissés) :</label>
    <input type="number" id="recette_livraison" name="recette_livraison" min="0" step="0.01" required>
  </div>
  <div>
    <label for="montant_carburant">Montant du carburant :</label>
    <input type="number" id="montant_carburant" name="montant_carburant" min="0" step="0.01" required>
  </div>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
