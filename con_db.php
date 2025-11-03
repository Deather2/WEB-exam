<?php
$serveris = "localhost";
    $lietotajs = "grobina1_sidorcenko";
    $parole = "aayGcp453WCu$";
    $db = "grobina1_sidorcenko";

    $savienojums = mysqli_connect($serveris, $lietotajs, $parole, $db);

    if($savienojums->connect_error){
        die("Savienojuma kļūda: ".$savienojums->connect_error);
    }
?>


