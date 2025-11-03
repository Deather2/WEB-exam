<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['lietotajvardsART'])){ echo json_encode(['error'=>'Neautorizēts']); exit; }

include('../../con_db.php');
$lietotajs = $_SESSION['lietotajvardsART'];

$stmt = $savienojums->prepare("SELECT lietotajvards, vards, uzvards, registracijas_datums FROM noliktava_lietotaji WHERE lietotajvards=?");
$stmt->bind_param("s",$lietotajs);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if($data){ $data['registracijas_datums'] = date('d/m/Y',strtotime($data['registracijas_datums'])); echo json_encode($data); }
else echo json_encode(['error'=>'Lietotājs nav atrasts']);
?>
