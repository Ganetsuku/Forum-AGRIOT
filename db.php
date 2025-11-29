<?php
// Configurações do banco de dados
$servername = "localhost";
$username = "root"; // padrão do XAMPP
$password = "";     // geralmente em branco no XAMPP
$dbname = "forum_iot"; // use o nome exato do seu banco criado no phpMyAdmin

// Cria conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
