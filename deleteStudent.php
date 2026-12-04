<?php
require_once __DIR__ . '/functions.php';

$id = (int)($_GET['id'] ?? 0);
$classe = (int)($_GET['classe'] ?? 0);

if ($id > 0) {
    deleteStudent($id);
}

header('Location: ' . ($classe > 0 ? ('getClass.php?id=' . $classe) : 'index.php'));
exit;
