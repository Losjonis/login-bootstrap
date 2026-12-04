<?php
session_start();
// Destruye la sesión actual para hacer el "cerrar sesion".
session_destroy();
// Te vuelve a redirigir a la pagina de inicio de sesión.
header('Location: index.php');
?>