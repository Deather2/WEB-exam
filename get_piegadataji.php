<?php
include 'con_db.php';

$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 3; 

$rezultats = $savienojums->query("SELECT * FROM noliktava_piegadataji ORDER BY nosaukums ASC LIMIT $limit OFFSET $offset");

$kopskaits = $savienojums->query("SELECT COUNT(*) AS skaits FROM noliktava_piegadataji")->fetch_assoc()['skaits'];

$rezultati = ['kopskaits' => $kopskaits, 'piegadataji' => []];

if ($rezultats->num_rows > 0) {
    while($row = $rezultats->fetch_assoc()) {
        $rezultati['piegadataji'][] = [
            'nosaukums' => $row['nosaukums'],
            'kontakta_persona' => $row['kontakta_persona'],
            'talrunis' => $row['talrunis'],
            'epasts' => $row['epasts'],
            'adrese' => $row['adrese']
        ];
    }
}

echo json_encode($rezultati);
$savienojums->close();
?>