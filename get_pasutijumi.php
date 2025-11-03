<?php
include "con_db.php"; 

$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 3;

$sql = "SELECT * FROM noliktava_pasutijumi ORDER BY izveidots DESC LIMIT $limit OFFSET $offset";
$result = $savienojums->query($sql);

$pasutijumi = [];
while($row = $result->fetch_assoc()) {
    $pasutijumi[] = $row;
}

$totalResult = $savienojums->query("SELECT COUNT(*) as total FROM noliktava_pasutijumi");
$total = $totalResult->fetch_assoc()['total'];

echo json_encode([
    'pasutijumi' => $pasutijumi,
    'total' => $total
]);
