<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkLogin() {
    if (empty($_SESSION['user']['IDCliente'])) {
        header("Location: ../pages/login.php");
        exit;
    }
}
