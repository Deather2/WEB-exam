<?php
session_start();
header('Content-Type: application/json');
include('../../con_db.php');

if(!isset($_SESSION['lietotajvardsART'])){
    echo json_encode(['success'=>false,'message'=>'Neautorizēts']);
    exit;
}

$lietotajs = $_SESSION['lietotajvardsART'];
$post = $_POST;

$new_username = trim($post['lietotajvards'] ?? '');
$vards = trim($post['vards'] ?? '');
$uzvards = trim($post['uzvards'] ?? '');
$old_password = $post['old_password'] ?? '';
$new_password = $post['new_password'] ?? '';
$confirm_password = $post['confirm_password'] ?? '';

$stmt = $savienojums->prepare("SELECT lietotajvards, vards, uzvards, parole FROM noliktava_lietotaji WHERE lietotajvards=?");
$stmt->bind_param("s", $lietotajs);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if(!$user){
    echo json_encode(['success'=>false,'message'=>'Lietotājs nav atrasts']);
    exit;
}

$changes=false;
$updates=[];
$params=[];
$types='';

if($new_username && $new_username !== $user['lietotajvards']){
    $check = $savienojums->prepare("SELECT COUNT(*) FROM noliktava_lietotaji WHERE lietotajvards=?");
    $check->bind_param("s", $new_username);
    $check->execute();
    $count = $check->get_result()->fetch_row()[0];
    if($count > 0){
        echo json_encode(['success'=>false,'message'=>'Lietotājvārds jau eksistē']);
        exit;
    }
    $changes = true;
    $updates[] = "lietotajvards=?";
    $params[] = $new_username;
    $types .= 's';
}

if($vards !== $user['vards']){
    $changes = true;
    $updates[] = "vards=?";
    $params[] = $vards;
    $types .= 's';
}
if($uzvards !== $user['uzvards']){
    $changes = true;
    $updates[] = "uzvards=?";
    $params[] = $uzvards;
    $types .= 's';
}

if($new_password || $confirm_password){
    if(!password_verify($old_password, $user['parole'])){
        echo json_encode(['success'=>false,'message'=>'Nepareiza pašreizējā parole']);
        exit;
    }
    if($new_password !== $confirm_password){
        echo json_encode(['success'=>false,'message'=>'Jaunās paroles nesakrīt']);
        exit;
    }
    $changes = true;
    $updates[] = "parole=?";
    $params[] = password_hash($new_password, PASSWORD_DEFAULT);
    $types .= 's';
}

if(!$changes){
    echo json_encode(['success'=>false,'message'=>'Nav izmaiņu']);
    exit;
}

$sql = "UPDATE noliktava_lietotaji SET ".implode(',', $updates)." WHERE lietotajvards=?";
$params[] = $lietotajs;
$types .= 's';

$stmt = $savienojums->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();

if($new_username && $new_username !== $user['lietotajvards']){
    $_SESSION['lietotajvardsART'] = $new_username;
}

echo json_encode(['success'=>true,'message'=>'Izmaiņas saglabātas']);
?>
