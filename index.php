<?php 
    session_start();

    if (isset($_SESSION['usuario_id'])) {
        header('Location: /musif/rote/rote.php?action=inicio');
        exit;
    } else {
        header('Location: /musif/views/login.php');
    }
?>
