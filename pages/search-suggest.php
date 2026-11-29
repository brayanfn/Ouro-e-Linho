<?php

require_once __DIR__ . '/../database/database.php';

header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');

if (mb_strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$stmt = $con->prepare(
    "SELECT id, name
     FROM products
     WHERE name LIKE :q
     ORDER BY name ASC
     LIMIT 5"
);
$stmt->execute([':q' => '%' . $q . '%']);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));