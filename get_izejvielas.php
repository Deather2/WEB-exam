<?php
include 'con_db.php';

$rezultats = $savienojums->query("SELECT nosaukums, daudzums FROM noliktava_izejvielas ORDER BY daudzums DESC LIMIT 10");

$kopskaits = $savienojums->query("SELECT COUNT(*) AS skaits FROM noliktava_izejvielas")->fetch_assoc()['skaits'];
$kop_daudzums = $savienojums->query("SELECT SUM(daudzums) AS summa FROM noliktava_izejvielas")->fetch_assoc()['summa'];

$top3_result = $savienojums->query("SELECT nosaukums FROM noliktava_izejvielas ORDER BY daudzums DESC LIMIT 3");
$top3 = [];
while($row = $top3_result->fetch_assoc()) $top3[] = $row['nosaukums'];

$data = [
    'stats' => [
        'kopskaits' => $kopskaits,
        'kop_daudzums' => $kop_daudzums,
        'top3' => implode(", ", $top3)
    ],
    'cards' => []
];

$i = 0;
while($row = $rezultats->fetch_assoc()){
    $highlight = '';
    if ($i==0) $highlight = 'top-1';
    elseif ($i==1) $highlight = 'top-2';
    elseif ($i==2) $highlight = 'top-3';

    $data['cards'][] = [
        'nosaukums' => $row['nosaukums'],
        'daudzums' => $row['daudzums'],
        'highlight' => $highlight
    ];
    $i++;
}

header('Content-Type: application/json');
echo json_encode($data);

$savienojums->close();
