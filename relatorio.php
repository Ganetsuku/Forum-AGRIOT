<?php
session_start();
require 'db.php';

// Apenas usuários logados podem ver relatório
if (!isset($_SESSION['user_id'])) {
    header("Location: inicio.php");
    exit();
}

// Query agrupando curtidas por post e topic
$sql = "
SELECT 
    posts.id,
    posts.titulo,
    posts.topico,
    users.nome AS autor,
    (SELECT COUNT(*) FROM curtidas WHERE curtidas.post_id = posts.id) AS total_likes
FROM posts
JOIN users ON posts.user_id = users.id
ORDER BY posts.topico ASC, total_likes DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang='pt-br'>
<head>
<meta charset='UTF-8'>
<title>Relatório de Curtidas</title>
<style>
body {
    background: #0d1117;
    color: #e6edf3;
    font-family: Arial;
    padding: 20px;
}
.container {
    background: #161b22;
    padding: 20px;
    border-radius: 10px;
    max-width: 1000px;
    margin: auto;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
}
h2 {
    text-align: center;
    color: #58a6ff;
}
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.table th, .table td {
    border: 1px solid #30363d;
    padding: 10px;
    text-align: left;
}
.table th {
    background: #21262d;
    color: #58a6ff;
}
.topic-title {
    font-size: 1.2em;
    font-weight: bold;
    background: #21262d;
    padding: 10px;
    border-left: 4px solid #58a6ff;
    margin-top: 25px;
}
a.btn {
    display: inline-block;
    background: #238636;
    color: white;
    padding: 10px 15px;
    border-radius: 6px;
    text-decoration: none;
    margin-bottom: 20px;
}
a.btn:hover {
    background: #2ea043;
}
</style>
</head>
<body>

<div class="container">
    <h2>📊 Relatório de Curtidas por Tópico</h2>

    <a href="relatorio_csv.php" class="btn">📥 Baixar Relatório em CSV</a>

    <?php
    $lastTopic = "";
    while ($row = $result->fetch_assoc()):
        if ($lastTopic != $row['topico']):
            // Quando troca de tópico, imprime título do tópico
            echo "<div class='topic-title'>🟦 Tópico: " . htmlspecialchars($row['topico']) . "</div>";
            echo "
            <table class='table'>
                <tr>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Curtidas</th>
                </tr>";
            $lastTopic = $row['topico'];
        endif;
    ?>

        <tr>
            <td><?= htmlspecialchars($row['titulo']); ?></td>
            <td><?= htmlspecialchars($row['autor']); ?></td>
            <td><?= $row['total_likes']; ?></td>
        </tr>

    <?php endwhile; ?>

    </table>
</div>

</body>
</html>
