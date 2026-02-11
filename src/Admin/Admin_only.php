<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['Permissoes'] !== 'Admin') {
    header(" Location: ../pages/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
    <head>
    <title>Ferramentas de Admistrador</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/Site/src/assets/imagens/favicon.ico">
</head>
</html>