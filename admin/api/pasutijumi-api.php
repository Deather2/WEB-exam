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
            $sql = $savienojums->prepare(
                "SELECT np.*, ni.nosaukums AS izejviela_nosaukums
                 FROM noliktava_pasutijumi np
                 LEFT JOIN noliktava_izejvielas ni ON np.izejviela_id = ni.id
                 WHERE np.id = ?"
            );
            $sql->bind_param("i", $id);
            $sql->execute();
            $row = $sql->get_result()->fetch_assoc();
            $sql->close();

            if ($row) {
                $row['izveidots'] = formatLatvianDate($row['izveidots']);
                $row['redigets'] = formatLatvianDate($row['redigets']);
                $response['success'] = true;
                $response['data'] = $row;
            } else {
                $response['message'] = 'Ieraksts nav atrasts';
            }
        }
        elseif ($action === 'list') {
            $sql = "SELECT np.*, ni.nosaukums AS izejviela_nosaukums
                    FROM noliktava_pasutijumi np
                    LEFT JOIN noliktava_izejvielas ni ON np.izejviela_id = ni.id
                    ORDER BY np.id DESC";
            $result = $savienojums->query($sql);
            $items = [];
            while ($row = $result->fetch_assoc()) {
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
            $izejviela_id = intval($_POST['izejviela_id'] ?? 0);
            $daudzums = intval($_POST['daudzums'] ?? 0);
            $pasutitajs = trim($_POST['pasutitajs'] ?? '');
            $statuss = trim($_POST['statuss'] ?? '');

            if ($izejviela_id <= 0) throw new Exception('Nepareiza izejvielas izvēle');
            if ($daudzums <= 0) throw new Exception('Daudzums ir obligāts un >0');
            if (!$pasutitajs) throw new Exception('Pasūtītājs ir obligāts lauks');
            if (!in_array($statuss, ['jauns','apstrāde','pabeigts'])) throw new Exception('Nepareizs statuss');

            if ($action === 'add') {
                $sql = $savienojums->prepare(
                    "INSERT INTO noliktava_pasutijumi (izejviela_id, daudzums, pasutitajs, statuss, izveidots, redigets)
                     VALUES (?, ?, ?, ?, NOW(), NOW())"
                );
                $sql->bind_param("iiss", $izejviela_id, $daudzums, $pasutitajs, $statuss);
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

                $current_sql = $savienojums->prepare("SELECT * FROM noliktava_pasutijumi WHERE id = ?");
                $current_sql->bind_param("i", $id);
                $current_sql->execute();
                $current_data = $current_sql->get_result()->fetch_assoc();
                $current_sql->close();

                $changed = false;
                if ($current_data['izejviela_id'] != $izejviela_id) $changed = true;
                if ($current_data['daudzums'] != $daudzums) $changed = true;
                if ($current_data['pasutitajs'] != $pasutitajs) $changed = true;
                if ($current_data['statuss'] != $statuss) $changed = true;

                if ($changed) {
                    $sql = $savienojums->prepare(
                        "UPDATE noliktava_pasutijumi
                         SET izejviela_id = ?, daudzums = ?, pasutitajs = ?, statuss = ?, redigets = NOW()
                         WHERE id = ?"
                    );
                    $sql->bind_param("iissi", $izejviela_id, $daudzums, $pasutitajs, $statuss, $id);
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

            $del_sql = $savienojums->prepare("DELETE FROM noliktava_pasutijumi WHERE id = ?");
            $del_sql->bind_param("i", $id);
            if ($del_sql->execute()) {
                $response['success'] = true;
                $response['message'] = 'Ieraksts veiksmīgi dzēsts';
            }
            $del_sql->close();
        }
        else throw new Exception('Nepareiza darbība');
    }
}
catch (Exception $e) { $response['message'] = $e->getMessage(); }
catch (Error $e) { $response['message'] = 'Neizdevās izpildīt pieprasījumu: '.$e->getMessage(); }

echo json_encode($response);
$savienojums->close();
