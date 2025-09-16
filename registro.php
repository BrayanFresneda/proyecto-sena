<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Registrarse</title>
    <link rel="stylesheet" href="styleregistro.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<!-- enlace para pagina principal -->
    <a href="index.php">🡐 Volver al inicio</a>

    <div class="title">
        <h1>REGISTRARSE</h1>
    </div>
<!-- formulario de registro usuarios-->
    <form id="registroForm" action="send.php" method="POST">
        
        <label for="nombre">Nombre completo:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Nombre completo" required />

        <label for="email">Correo:</label>
        <input type="email" id="email" name="email" placeholder="Correo" required />

        <label for="password">Contraseña:</label>
        <div style="position: relative;">
            <input type="password" id="password" name="password" placeholder="Contraseña" required />
            <span onclick="togglePassword('password')" style="position: absolute; right: 10px; top: 10px; cursor: pointer;">👁️</span>
        </div>

        <label for="confirmPassword">Confirmar contraseña:</label>
        <div style="position: relative;">
            <input type="password" id="confirmPassword" placeholder="Confirmar contraseña" required />
            <span onclick="togglePassword('confirmPassword')" style="position: absolute; right: 10px; top: 10px; cursor: pointer;">👁️</span>
        </div>

        <label for="tipoUsuario">Tipo de usuario:</label>
        <select name="tipo" id="tipoUsuario" required>
            <option value="">Selecciona tipo de usuario</option>
            <option value="cliente">Cliente</option>
            <option value="vendedor">Vendedor</option>
        </select>
<!-- espacios demas si el tipo de usuario es vendedor -->
        <div id="datosVendedor" style="display: none;">
            <label for="empresa">Nombre de la empresa:</label>
            <input type="text" name="empresa" id="empresa" placeholder="Nombre de la empresa o tienda" />

            <label for="nit">NIT:</label>
            <input type="text" name="nit" id="nit" placeholder="NIT de la empresa" />

            <label for="telefono">Teléfono:</label>
            <input type="tel" name="telefono" id="telefono" placeholder="Teléfono de contacto" />
        </div>

        <div class="terminos-container">
            <input type="checkbox" id="terminosycondiciones" required />
            <label for="terminosycondiciones">
                Acepto los <a href="terminosycondiciones.html" target="_blank">Términos y Condiciones</a>
            </label>
        </div>

        <button type="submit" name="send">Registrar</button>
    </form>

    <!-- JavaScript de la pagina de registro-->
    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === "password" ? "text" : "password";
        }

        document.addEventListener('DOMContentLoaded', () => {
            const tipoUsuario = document.getElementById('tipoUsuario');
            const datosVendedor = document.getElementById('datosVendedor');
            const form = document.getElementById('registroForm');

            tipoUsuario.addEventListener('change', function () {
                datosVendedor.style.display = this.value === 'vendedor' ? 'block' : 'none';
            });
// Evita envío inmediato del form
            form.addEventListener('submit', function (e) {
                e.preventDefault(); 
                
                const pass = document.getElementById('password').value;
                const confirm = document.getElementById('confirmPassword').value;
                
                if (pass !== confirm) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Las contraseñas no coinciden',
                        confirmButtonText: 'Intentar de nuevo'
                    });
                    return;
                }
// cuadro de mendaje de registro exitoso
                Swal.fire({
                    icon: 'success',
                    title: '¡Registro exitoso!',
                    text: 'Gracias por registrarte. ¡Bienvenido a nuestra tienda!',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    form.submit(); 
                });
            });
        });
    </script>
</body>
