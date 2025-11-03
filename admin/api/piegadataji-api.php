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
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $action = $_GET['action'] ?? 'list';

        if ($action === 'get' && isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = $savienojums->prepare("SELECT * FROM noliktava_piegadataji WHERE id = ?");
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
            $sql = "SELECT * FROM noliktava_piegadataji ORDER BY id DESC";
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
            $kontakta_persona = trim($_POST['kontakta_persona'] ?? '');
            $talrunis = trim($_POST['talrunis'] ?? '');
            $epasts = trim($_POST['epasts'] ?? '');
            $adrese = trim($_POST['adrese'] ?? '');

            if (empty($nosaukums)) throw new Exception('Nosaukums ir obligāts');
            if (empty($kontakta_persona)) throw new Exception('Kontakta persona ir obligāta');

            if ($action === 'add') {
                $sql = $savienojums->prepare("INSERT INTO noliktava_piegadataji (nosaukums, kontakta_persona, talrunis, epasts, adrese) VALUES (?, ?, ?, ?, ?)");
                $sql->bind_param("sssss", $nosaukums, $kontakta_persona, $talrunis, $epasts, $adrese);
                if ($sql->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Piegādātājs pievienots';
                    $response['id'] = $savienojums->insert_id;
                }
                $sql->close();
            }

            elseif ($action === 'edit') {
                $id = intval($_POST['id'] ?? 0);
                if ($id <= 0) throw new Exception('Nepareizs ID');

                $sql = $savienojums->prepare("UPDATE noliktava_piegadataji SET nosaukums=?, kontakta_persona=?, talrunis=?, epasts=?, adrese=?, redigets=NOW() WHERE id=?");
                $sql->bind_param("sssssi", $nosaukums, $kontakta_persona, $talrunis, $epasts, $adrese, $id);
                if ($sql->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Dati atjaunināti';
                }
                $sql->close();
            }
        }

        elseif ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) throw new Exception('Nepareizs ID');

            $sql = $savienojums->prepare("DELETE FROM noliktava_piegadataji WHERE id = ?");
            $sql->bind_param("i", $id);
            if ($sql->execute()) {
                $response['success'] = true;
                $response['message'] = 'Ieraksts dzēsts';
            }
            $sql->close();
        }

        else throw new Exception('Nepareiza darbība');
    }
}
catch (Exception $e) { $response['message'] = $e->getMessage(); }
catch (Error $e) { $response['message'] = 'Kļūda: '.$e->getMessage(); }

echo json_encode($response);
$savienojums->close();
