<?php
require_once __DIR__ . '/functions.php';
$classes = getClasses();
header('Content-Type: application/json; charset=utf-8');
echo json_encode($classes, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
