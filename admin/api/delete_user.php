<?php
session_start();
header('Content-Type: application/json');
include('../../con_db.php');

if(!isset($_SESSION['lietotajvardsART'])){ echo json_encode(['success'=>false,'message'=>'Neautorizēts']); exit; }

$lietotajs = $_SESSION['lietotajvardsART'];
$stmt = $savienojums->prepare("UPDATE noliktava_lietotaji SET statuss='dzēsts' WHERE lietotajvards=?");
$stmt->bind_param("s",$lietotajs);
$stmt->execute();

echo json_encode(['success'=>true,'message'=>'Konts dzēsts']);
?>
