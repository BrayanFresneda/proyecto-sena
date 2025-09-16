<?php
// conexión a la BD
include("conexion.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger datos del formulario
    $nombre   = trim($_POST['nombre']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $rol      = trim($_POST['tipo']);
    $empresa  = isset($_POST['empresa']) ? trim($_POST['empresa']) : null;
    $nit      = isset($_POST['nit']) ? trim($_POST['nit']) : null;
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : null;

// Cifrar la contraseña para mas seguridad
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

//Verificacion de correo si ya existe
$check = "SELECT id_usuario FROM usuarios WHERE email = ?";
$stmtCheck = mysqli_prepare($conex, $check);

if ($stmtCheck) {
    mysqli_stmt_bind_param($stmtCheck, "s", $email);
    mysqli_stmt_execute($stmtCheck);
    mysqli_stmt_store_result($stmtCheck);

    if (mysqli_stmt_num_rows($stmtCheck) > 0) {
        echo "<script>alert('El correo ya está registrado.'); window.location='registro.php';</script>";
        mysqli_stmt_close($stmtCheck);
        exit;
    }
    mysqli_stmt_close($stmtCheck);
} else {
    die("Error en la consulta de verificación: " . mysqli_error($conex));
}

// Inserta nuevo usuario
$consulta = "INSERT INTO usuarios (nombre, email, password, rol, empresa, nit, telefono) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmtInsert = mysqli_prepare($conex, $consulta);

if ($stmtInsert) {
    mysqli_stmt_bind_param($stmtInsert, "sssssss", 
        $nombre, 
        $email, 
        $passwordHash, 
        $rol, 
        $empresa, 
        $nit, 
        $telefono
    );

    if (mysqli_stmt_execute($stmtInsert)) {
        echo "<script>alert('Registro exitoso.'); window.location='index.php';</script>";
    } else {
        echo "Error al registrar: " . mysqli_stmt_error($stmtInsert);
    }

    mysqli_stmt_close($stmtInsert);
} else {
    die("Error al preparar el INSERT: " . mysqli_error($conex));
}}
?>