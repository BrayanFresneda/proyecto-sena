<?php
session_start();
// if de verificacion de inicio seccion con id del usuario
if (!isset($_SESSION['id'])) {
    //redireccion al login from si el id no existe
    header("Location: login.php");
    exit;
}
// mensaje de bienvanida para usuarios que inician seccion
echo "<h1>Bienvenido Vendedor, " . $_SESSION['nombre'] . "</h1>";
// enlace para cerrar seccion
echo "<a href='logout.php'>Cerrar sesión</a>";
