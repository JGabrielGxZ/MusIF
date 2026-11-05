<?php 
    session_start();

    if (isset($_SESSION['usuario_id'])) {
        header('Location: /musif/views/index.php');
        exit;
    } else {
        header('Location: /musif/views/login.php');
    }
?>