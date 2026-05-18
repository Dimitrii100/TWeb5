<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

$gen    = trim($_GET['gen']   ?? '');
$search = trim($_GET['cauta'] ?? '');

$params = [];
$where  = [];

if ($gen !== '' && $gen !== 'Toate') {
    $where[]         = 'c.gen = :gen';
    $params[':gen']  = $gen;
}
if ($search !== '') {
    $where[]         = '(c.titlu LIKE :s1 OR a.nume LIKE :s2)';
    $params[':s1']   = '%' . $search . '%';
    $params[':s2']   = '%' . $search . '%';
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

try {
    $stmt = db()->prepare(
        "SELECT c.titlu, c.gen, c.descriere, c.cover_cls, a.nume AS autor_nume
         FROM carti c JOIN autori a ON c.autor_id = a.id
         $whereSQL
         ORDER BY c.id"
    );
    $stmt->execute($params);
    $carti = $stmt->fetchAll();
    echo json_encode(['carti' => $carti]);
} catch (Exception $e) {
    echo json_encode(['carti' => [], 'error' => $e->getMessage()]);
}
