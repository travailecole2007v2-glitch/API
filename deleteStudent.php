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

$id = (int)($_GET['id'] ?? 0);
$classe = (int)($_GET['classe'] ?? 0);

// TODO : supprimer l'élève par son id
if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM eleves WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: ' . ($classe > 0 ? ('getClass.php?id=' . $classe) : 'index.php'));
exit;