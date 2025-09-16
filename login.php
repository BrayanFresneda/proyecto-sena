<html lang="es">
    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="stylelogin.css">
</head>
<body>
<!-- enlace para ir a pagina principal -->
    <a href="index.php">🡐 Volver al inicio</a>

    <div class="container">
        <div class="imagenlogin">
<!-- imagen de inicio de seccion -->
            <img src="https://previews.123rf.com/images/olegtoka/olegtoka1709/olegtoka170900015/85454831-illustration-of-set-stationery-for-studying-and-office.jpg" alt="imagen login">
        </div>
        
        <div class="form">
<!-- formulario inicio de seccion -->
            <form action="login_init.php" method="POST">
                <h1>Login</h1>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="Correo electrónico">

                <label for="password">password</label>
                <input type="password" id="password" name="password" required placeholder="Contraseña">

                <a href="olvidocontraseña.html" target="_blank">¿Olvidaste tu contraseña?</a>
<!-- boton de para inicio de seccion -->
                <button type="submit">Iniciar Sesión</button>
            </form>
        </div>
    </div>
</body>
</html>
