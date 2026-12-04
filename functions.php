<?php
require_once __DIR__ . '/conf.php';

function getClasses(): array {
    global $pdo;
    return $pdo->query("SELECT * FROM classes ORDER BY nom")->fetchAll();
}

function getClassById(int $id): ?array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
    $stmt->execute([$id]);
    $c = $stmt->fetch();
    return $c ?: null;
}

function getStudentsByClassId(int $classId): array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM eleves WHERE classe_id = ? ORDER BY nom, prenom");
    $stmt->execute([$classId]);
    return $stmt->fetchAll();
}

function addClass(string $nom): void {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO classes (nom) VALUES (?)");
    $stmt->execute([$nom]);
}

function addStudent(string $nom, string $prenom, string $dateNaissance, int $classId): void {
    global $pdo;
    $stmt = $pdo->prepare(
        "INSERT INTO eleves (nom, prenom, date_naissance, classe_id) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$nom, $prenom, $dateNaissance, $classId]);
}

function deleteStudent(int $id): void {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM eleves WHERE id = ?");
    $stmt->execute([$id]);
}
