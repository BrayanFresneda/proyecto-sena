<?php
//inicializar seccion
session_start();

// eliminar datos de la seccion iniciada
session_destroy();

//redireccion a pagina principal
header("Location: index.php");
exit;
