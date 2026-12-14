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
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
