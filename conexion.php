<?php

//conexion creada a nuestra bd mysql//
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pcyu";
$port = 3307;


$conex = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
