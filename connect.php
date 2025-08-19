<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "sol_cafe";

    $koneksi = mysqli_connect($host,$user,$pass,$db);
    if(!$koneksi){
        die ("Tidak Terkoneksi");
    }
?>