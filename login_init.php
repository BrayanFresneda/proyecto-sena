<?php
session_start();
//incluimos el archivo conexion.php
include("conexion.php");

//if para indicar que nuestro formulario fue creado con html
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

//seccion para buscar el usuario por email
    $sql = "SELECT id_usuario, nombre, password, rol FROM usuarios WHERE email = ?";
    $stmt = mysqli_prepare($conex, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
// Verificion de contraseña encriptada
        if (password_verify($password, $row['password'])) {
            
// seccion para guardar datos
            $_SESSION['id_usuario']     = $row['id_usuario'];
            $_SESSION['nombre'] = $row['nombre'];
            $_SESSION['rol']    = $row['rol'];

// Redirigir a la pagina establecida según el rol
            if ($row['rol'] === 'cliente') {
                header("Location: pagin_cliente.php");
            } elseif ($row['rol'] === 'vendedor') {
                header("Location: pagin_vendedor.php");
            } else {
                header("Location: index.php");
            }
            exit;

// else para cuando la contraseña sea incorrecta
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.location='login.php';</script>";
        }
// else para cuando el correo no exista o no cuente con una cuenta
    } else {
        echo "<script>alert('No existe una cuenta con ese correo'); window.location='login.php';</script>";
    }
// cierre de sentencias
    mysqli_stmt_close($stmt);
}
?>
