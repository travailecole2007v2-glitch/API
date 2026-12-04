<?php
require_once __DIR__ . '/functions.php';
$classes = getClasses();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Gestion école</title>
</head>
<body>
  <h1>Gestion des classes</h1>

  <p><a href="addClass.php">Ajouter une classe</a></p>

  <h2>Liste des classes</h2>
  <ul>
    <?php foreach ($classes as $c): ?>
      <li>
        <a href="getClass.php?id=<?= (int)$c['id'] ?>">
          <?= htmlspecialchars($c['nom']) ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
