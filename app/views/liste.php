<?php ob_start(); ?>

<p><a href="/tournee/nouvelle">Saisir une tournée</a></p>

<form action="/liste" method="post">
  <label for="">Nom :</label>
  <input type="text" name="nom" id=""><br>
  <label for=""> Prenom :</label>
  <input type="text" name="prenom" id=""><br>
  <label for="">Email :</label>
  <input type="email" name="email" id=""><br>
  <label for="">Promotion</label>
  <input type="text" name="promo" id=""><br>
  <button type="submit">ADD</button>
</form>

<h1>Liste des étudiants</h1>
<table>
  <tr>
    <th>#</th>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Promo</th>
    <th></th>
  </tr>
  <?php foreach ($etudiants as $e): ?>
    <tr>
      <td><?= $e['id'] ?></td>
      <td><?= htmlspecialchars($e['nom']) ?></td>
      <td><?= htmlspecialchars($e['prenom']) ?></td>
      <td><?= htmlspecialchars($e['promo']) ?></td>
      <td><a href="/etudiant/<?= $e['id'] ?>">Voir la fiche</a></td>
    </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean();
include __DIR__ . '/layout.php'; ?>