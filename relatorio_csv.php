<?php
session_start();
require 'db.php';

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=relatorio_curtidas.csv");

$output = fopen("php://output", "w");
fputcsv($output, ["Tópico", "Título", "Autor", "Curtidas"]);

$sql = "
SELECT 
    posts.titulo,
    posts.topico,
    users.nome AS autor,
    (SELECT COUNT(*) FROM curtidas WHERE curtidas.post_id = posts.id) AS total_likes
FROM posts
JOIN users ON posts.user_id = users.id
ORDER BY posts.topico ASC, total_likes DESC
";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['topico'],
        $row['titulo'],
        $row['autor'],
        $row['total_likes']
    ]);
}

fclose($output);
exit();
