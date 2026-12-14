<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Coopérative de livraison à moto</title>
<style>
body{font-family:system-ui,sans-serif;max-width:640px;margin:2rem auto;padding:0 1rem;color:#222}
a{color:#222E76}label{display:block;margin:.8rem 0 .25rem}
input,select{box-sizing:border-box;width:100%;padding:.45rem}
button{margin-top:1rem;padding:.5rem .8rem}
span{display:block;color:#b00}
</style>
</head>
<body>
<?php if (!empty($_SESSION['user'])): ?>
<p style="text-align:right">Connecté : <?= htmlspecialchars($_SESSION['user']) ?> — <a href="/logout">Déconnexion</a></p>
<?php endif; ?>
<?= $content ?></body>
</html>
