<?php
require_once __DIR__ . '/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');

    if ($nom === '') {
        $error = "Le nom de la classe est obligatoire.";
    } else {
        addClass($nom);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Ajouter une classe</title>
</head>
<body>
  <p><a href="index.php">Retour</a></p>
  <h1>Ajouter une classe</h1>

  <?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <input name="nom" required>
    <button type="submit">Ajouter</button>
  </form>
</body>
</html>
