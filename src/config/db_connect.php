<?php
$servername = "localhost";  // ou o IP do servidor
$username = "root";         // seu usuário MySQL
$password = "";             // sua senha MySQL
$dbname = "loja_online";      // nome do banco de dados


$conn = new mysqli($servername, password: $password,  database: $dbname);
// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
