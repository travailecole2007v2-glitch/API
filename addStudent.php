<?php
$pdo = new PDO(
    'mysql:host=localhost;dbname=gestion_ecole;charset=utf8',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

// TODO 1 : récupérer toutes les classes pour le menu déroulant
$classes = $pdo->query("SELECT * FROM classes ORDER BY nom")->fetchAll();
$defaultClasse = (int)($_GET['classe'] ?? 0);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $classe = (int)($_POST['classe'] ?? 0);

    if ($nom === '' || $prenom === '' || $date === '' || $classe <= 0) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        // TODO 2 : insérer l'élève dans la table eleves
        $stmt = $pdo->prepare(
            "INSERT INTO eleves (nom, prenom, date_naissance, classe_id) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$nom, $prenom, $date, $classe]);
        header('Location: getClass.php?id=' . $classe);
        exit;
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Ajouter un élève</title>
</head>
<body>
  <p><a href="index.php">Retour</a></p>
  <h1>Ajouter un élève</h1>

  <?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <div>
      <input name="nom" placeholder="Nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
    </div>
    <div>
      <input name="prenom" placeholder="Prénom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
    </div>
    <div>
      <input type="date" name="date" value="<?= htmlspecialchars($_POST['date'] ?? '') ?>" required>
    </div>
    <div>
      <select name="classe" required>
        <option value="">-- choisir --</option>
        <?php
          $selected = (int)($_POST['classe'] ?? $defaultClasse);
          foreach ($classes as $c):
        ?>
          <option value="<?= (int)$c['id'] ?>" <?= ($selected === (int)$c['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['nom']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit">Ajouter</button>
  </form>
</body>
</html>