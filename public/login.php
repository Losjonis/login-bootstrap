<?php
session_start();
// Comprobar el usuario y contraseña establecidos por defecto
if($_POST['username']=='Marcos' && $_POST['password']=='Marcos01'){
    $_SESSION['username'] = $_POST['username'];
    // Guarda la hora actual
    date_default_timezone_set('Europe/Madrid');
    $_SESSION['last_login']=date('H:i');
    // Te redirige al principal
    header('Location: principal.php');
}else{
    $_SESSION['error'] = 'Usuario o contraseña incorrectos';
    header('Location: index.php');
}
?>