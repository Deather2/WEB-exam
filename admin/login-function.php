<?php
include('../con_db.php');
if(isset($_POST["ielogoties"])){
    session_start();

    $lietotajvards = $_POST['lietotajs'];
    $parole = $_POST['parole'];

    $sql = $savienojums->prepare("SELECT * FROM noliktava_lietotaji WHERE lietotajvards = ?");
    $sql->bind_param("s", $lietotajvards);
    $sql->execute();
    $rezultats = $sql->get_result();
    $lietotajs = $rezultats->fetch_assoc();

    if ($lietotajs && password_verify($parole, $lietotajs['parole']) && $lietotajs['statuss'] == 'aktīvs') {
        $_SESSION['lietotajvardsART'] = $lietotajs['lietotajvards'];
    }else if($lietotajs['statuss'] == 'dzēsts'){
        $_SESSION['pazinojums'] = "Jūsu konts ir dzēsts!";
    } else {
        $_SESSION['pazinojums'] = "Nepareizs lietotājvārds vai parole!";
    }

    header("Location: ./");
    $sql->close();
    $savienojums->close();
}
?>
