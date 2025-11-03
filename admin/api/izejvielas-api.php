<?php
session_start();
if(!isset($_SESSION['lietotajvardsART'])){
    header("Location: ../login.php");
    exit();
}
error_reporting(0);
ini_set('display_errors', 0);

include('../../con_db.php');
header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => ''];

function formatLatvianDate($datetime) {
    return date('d.m.Y H:i:s', strtotime($datetime));
}

try {
    $target_dir = "../../images/";
    if (!is_dir($target_dir) && !mkdir($target_dir, 0755, true)) {
        throw new Exception('Neizdevās izveidot mapi images/');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $action = $_GET['action'] ?? 'list';

        if ($action === 'get' && isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = $savienojums->prepare("SELECT * FROM noliktava_izejvielas WHERE id = ?");
            if (!$sql) throw new Exception('SQL prepare error: ' . $savienojums->error);
            $sql->bind_param("i", $id);
            $sql->execute();
            $row = $sql->get_result()->fetch_assoc();
            $sql->close();

            if ($row) {
                $row['izveidots'] = formatLatvianDate($row['izveidots']);
                $row['redigets'] = formatLatvianDate($row['redigets']);
                $response['success'] = true;
                $response['data'] = $row;
            } else $response['message'] = 'Ieraksts nav atrasts';
        }
        elseif ($action === 'list') {
            $sql = "SELECT ni.*, p.nosaukums AS piegadataja_nosaukums
                    FROM noliktava_izejvielas ni
                    LEFT JOIN noliktava_piegadataji p ON ni.piegadataja_id = p.id
                    ORDER BY ni.id DESC";
            $result = $savienojums->query($sql);
            $items = [];
            while ($row = $result->fetch_assoc()) {
                $row['izveidots'] = formatLatvianDate($row['izveidots']);
                $row['redigets'] = formatLatvianDate($row['redigets']);
                $items[] = $row;
            }
            $response['success'] = true;
            $response['data'] = $items;
        }
        else $response['message'] = 'Nepareiza GET darbība';
    }

    elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'add' || $action === 'edit') {
            $nosaukums = trim($_POST['nosaukums'] ?? '');
            $apraksts = trim($_POST['apraksts'] ?? '');
            $daudzums = intval($_POST['daudzums'] ?? 0);
            $piegadataja_id = !empty($_POST['piegadataja_id']) ? intval($_POST['piegadataja_id']) : null;

            if (empty($nosaukums)) throw new Exception('Nosaukums ir obligāts lauks');
            if ($daudzums < 0) throw new Exception('Daudzums nevar būt negatīvs');

            if ($piegadataja_id) {
                $check_sql = $savienojums->prepare("SELECT id FROM noliktava_piegadataji WHERE id = ?");
                $check_sql->bind_param("i", $piegadataja_id);
                $check_sql->execute();
                $res = $check_sql->get_result();
                if ($res->num_rows === 0) throw new Exception('Piegādātājs ar ID ' . $piegadataja_id . ' nav atrasts');
                $check_sql->close();
            }

            $attels = '';
            if (isset($_FILES['attels']) && $_FILES['attels']['error'] === 0) {
                $imageFileType = strtolower(pathinfo($_FILES["attels"]["name"], PATHINFO_EXTENSION));
                if (!in_array($imageFileType, ['jpg','jpeg','png','gif'])) throw new Exception('Nepieļaujams attēla formāts');
                $timestamp = time();
                $attels = "images/" . $timestamp . '_' . basename($_FILES["attels"]["name"]);
                if (!move_uploaded_file($_FILES["attels"]["tmp_name"], "../../" . $attels)) throw new Exception('Kļūda augšupielādējot attēlu');
            }

            if ($action === 'add') {
                $sql = $savienojums->prepare("INSERT INTO noliktava_izejvielas (nosaukums, apraksts, daudzums, piegadataja_id, attels) VALUES (?, ?, ?, ?, ?)");
                $sql->bind_param("sssis", $nosaukums, $apraksts, $daudzums, $piegadataja_id, $attels);
                if ($sql->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Ieraksts veiksmīgi pievienots';
                    $response['id'] = $savienojums->insert_id;
                }
                $sql->close();
            }

            elseif ($action === 'edit') {
                $id = intval($_POST['id'] ?? 0);
                if ($id <= 0) throw new Exception('Nepareizs ID');

                $current_sql = $savienojums->prepare("SELECT * FROM noliktava_izejvielas WHERE id = ?");
                $current_sql->bind_param("i", $id);
                $current_sql->execute();
                $current_data = $current_sql->get_result()->fetch_assoc();
                $current_sql->close();

                $changed = false;
                if ($current_data['nosaukums'] !== $nosaukums) $changed = true;
                if ($current_data['apraksts'] !== $apraksts) $changed = true;
                if ($current_data['daudzums'] != $daudzums) $changed = true;
                if ($current_data['piegadataja_id'] != $piegadataja_id) $changed = true;
                if ($attels) $changed = true;

                if ($changed) {
                    $update_fields = "nosaukums = ?, apraksts = ?, daudzums = ?, piegadataja_id = ?";
                    $params = "ssis";
                    $values = [$nosaukums, $apraksts, $daudzums, $piegadataja_id];
                    if ($attels) { $update_fields .= ", attels = ?"; $params .= "s"; $values[] = $attels; }
                    $update_fields .= ", redigets = NOW()";
                    $values[] = $id; $params .= "i";

                    $sql = $savienojums->prepare("UPDATE noliktava_izejvielas SET $update_fields WHERE id = ?");
                    $sql->bind_param($params, ...$values);
                    if ($sql->execute()) {
                        $response['success'] = true;
                        $response['message'] = 'Ieraksts veiksmīgi atjaunināts';
                    }
                    $sql->close();
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Nav veiktas izmaiņas';
                }
            }
        }

        elseif ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) throw new Exception('Nepareizs ID');

            $sql = $savienojums->prepare("SELECT attels FROM noliktava_izejvielas WHERE id = ?");
            $sql->bind_param("i", $id);
            $sql->execute();
            $res = $sql->get_result()->fetch_assoc();
            $sql->close();
            if (!empty($res['attels']) && file_exists("../../".$res['attels'])) unlink("../../".$res['attels']);

            $del_sql = $savienojums->prepare("DELETE FROM noliktava_izejvielas WHERE id = ?");
            $del_sql->bind_param("i", $id);
            if ($del_sql->execute()) { $response['success'] = true; $response['message'] = 'Ieraksts veiksmīgi dzēsts'; }
            $del_sql->close();
        }
        else throw new Exception('Nepareiza darbība');
    }
}
catch (Exception $e) { $response['message'] = $e->getMessage(); }
catch (Error $e) { $response['message'] = 'Neizdevās izpildīt pieprasījumu: '.$e->getMessage(); }

echo json_encode($response);
$savienojums->close();
