<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destruir la sesión
$_SESSION = [];
session_destroy();

// Redirigir al login
header('Location: ./inicioDash.php');
exit;
