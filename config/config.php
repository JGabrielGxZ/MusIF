<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once "db.php";

    

?>

<html>
    <head>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>
</html>