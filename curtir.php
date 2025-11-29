<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "erro";
    exit();
}

$user = intval($_SESSION['user_id']);
$post = intval($_POST['post_id']);

// verifica se já curtiu
$check = $conn->query("SELECT id FROM curtidas WHERE user_id=$user AND post_id=$post");

if ($check->num_rows > 0) {
    // remove curtida
    $conn->query("DELETE FROM curtidas WHERE user_id=$user AND post_id=$post");
    echo "descurtido";  // <-- EXATAMENTE O QUE O JS ESPERA
} else {
    // adiciona curtida
    $conn->query("INSERT INTO curtidas (user_id, post_id) VALUES ($user, $post)");
    echo "curtido";  // <-- EXATAMENTE O QUE O JS ESPERA
}
