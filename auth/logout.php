<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado()) {
    redirecionar('auth/login.php');
}

session_destroy();
header('Location: ' . SITE_URL . 'auth/login.php');
?>
