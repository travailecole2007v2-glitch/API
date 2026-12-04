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

$classId = (int)($_GET['id'] ?? 0);

// TODO 1 : récupérer la classe par son id
$classe = null;
if ($classId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
    $stmt->execute([$classId]);
    $classe = $stmt->fetch() ?: null;
}

if (!$classe) {
    http_response_code(404);
    echo "Classe introuvable.";
    exit;
}

// TODO 2 : récupérer les élèves de la classe (champ = classe_id)
$stmt = $pdo->prepare("SELECT * FROM eleves WHERE classe_id = ? ORDER BY nom, prenom");
$stmt->execute([$classId]);
$students = $stmt->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Élèves</title>
</head>
<body>
  <p><a href="index.php">Retour</a></p>
  <h1>Élèves de <?= htmlspecialchars($classe['nom']) ?></h1>

  <p><a href="addStudent.php?classe=<?= (int)$classe['id'] ?>">Ajouter un élève</a></p>

  <?php if (empty($students)): ?>
    <p>Aucun élève dans cette classe.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($students as $s): ?>
        <li>
          <?= htmlspecialchars($s['prenom'].' '.$s['nom']) ?>
          (<?= htmlspecialchars($s['date_naissance']) ?>)
          <a href="deleteStudent.php?id=<?= (int)$s['id'] ?>&classe=<?= (int)$classe['id'] ?>"
             onclick="return confirm('Supprimer cet élève ?');">Supprimer</a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</body>
</html>