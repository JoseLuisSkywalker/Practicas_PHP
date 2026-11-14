<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario_autenticado'])) {
    header('Location: login.php');
    exit; // importante: detiene el script tras redirigir
}

?>