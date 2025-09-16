<?php
session_start();
// if de verificacion de inicio seccion con id del usuario
if (!isset($_SESSION['id_usuario'])) {
//redireccion al login from si el id no existe
    header("Location: login.php");
    exit;
}
// mensaje de bienvanida para usuarios que inician seccion
echo "<h1>Bienvenido Cliente, " . $_SESSION['nombre'] . "</h1>";
// enlace para cerrar seccion
echo "<a href='logout.php'>Cerrar sesión</a>";
echo "<a href='productos.html'>productos</a>";

