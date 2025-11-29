<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $post_id = $_POST['post_id'];
    $conteudo = trim($_POST['conteudo']);
    $user_id = $_SESSION['user_id'];
    $anonimo = isset($_POST['anonimo']) ? 1 : 0;

    if (!empty($conteudo)) {
        // Prepara a inserção incluindo o campo 'anonimo'
        $stmt = $conn->prepare("INSERT INTO respostas (post_id, user_id, conteudo, data, anonimo) VALUES (?, ?, ?, NOW(), ?)");
        $stmt->bind_param("iisi", $post_id, $user_id, $conteudo, $anonimo);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: index.php");
exit();
?>
