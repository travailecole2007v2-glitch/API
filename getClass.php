<?php
require_once __DIR__ . '/functions.php';

$classId = (int)($_GET['id'] ?? 0);
$classe = ($classId > 0) ? getClassById($classId) : null;

if (!$classe) {
    http_response_code(404);
    echo "Classe introuvable.";
    exit;
}

$students = getStudentsByClassId($classId);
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
