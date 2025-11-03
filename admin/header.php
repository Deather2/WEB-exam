<?php
session_start();
if(!isset($_SESSION['lietotajvardsART'])){
    header("Location: login.php");
    exit;
}
$lietotajs = $_SESSION['lietotajvardsART'];

include('../con_db.php'); 

$sql = $savienojums->prepare("SELECT vards, uzvards, registracijas_datums FROM noliktava_lietotaji WHERE lietotajvards = ?");
$sql->bind_param("s", $lietotajs);
$sql->execute();
$result = $sql->get_result();
$user_info = $result->fetch_assoc();

$vards = $user_info['vards'] ?? '';
$uzvards = $user_info['uzvards'] ?? '';
$registracijas_datums = $user_info['registracijas_datums'] ?? '';
?>
<!DOCTYPE html>
<html lang="lv"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Noliktava</title>
    <link rel="shortcut icon" href="../images/noliktavaLogo.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css"> 
    <script src="script.js" defer></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>
<header class="header"> 
    <div class="header-left">
        <a href="./" class="logo">
            <img src="../images/noliktavaLogo.png" class="logo-img"> 
            <span class="logo-text">Noliktava Admin</span> 
        </a>
    </div>
    <nav class="header-nav">
        <div class="nav-links">
            <a href="./" class="nav-link">Sākums</a>
            <a href="izejvielas.php" class="nav-link">Izejvielas</a>
            <a href="piegadataji.php" class="nav-link">Piegādātāji</a>
            <a href="pasutijumi.php" class="nav-link">Pasūtījumi</a>
            <a href="logout.php" class="nav-link logout">Izlogoties</a> 
        </div>
        <div class="user-section">
            <i class="fa-solid fa-user user-icon" title="Lietotājs"></i>
            <div class="user-modal-overlay">
                <div class="user-modal">
                    <button class="modal-close-btn"><i class="fa-solid fa-times"></i></button>
                    <h2>Lietotāja informācija</h2>
                    <div class="user-modal-content">
                        <form id="user-edit-form">
                            <p><strong>Lietotājvārds:</strong><br>
                                <input type="text" name="lietotajvards" id="user-username-input" required>
                            </p>
                            <p><strong>Vārds:</strong><br>
                                <input type="text" name="vards" id="user-name-input" required>
                            </p>
                            <p><strong>Uzvārds:</strong><br>
                                <input type="text" name="uzvards" id="user-lastname-input" required>
                            </p>
                            <p><strong>Reģistrācijas datums:</strong><br>
                                <span id="user-date"></span>
                            </p>
                            <p><strong>Mainīt paroli:</strong></p>
                            <input type="password" name="old_password" placeholder="Pašreizējā parole">
                            <input type="password" name="new_password" placeholder="Jaunā parole">
                            <input type="password" name="confirm_password" placeholder="Atkārtoti jaunā parole">
                            <button type="submit">Saglabāt izmaiņas</button>
                            <button type="button" id="delete-account-btn">Dzēst kontu</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="burger"> 
            <i class="fa-solid fa-bars"></i>
        </div>
    </nav>
</header>

<div class="pazinojumi"></div>