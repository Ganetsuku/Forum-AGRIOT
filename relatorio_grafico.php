<?php
require 'db.php';

// Consulta de curtidas por tópico (gênero)
$sql = "
SELECT posts.topico, COUNT(curtidas.id) AS total_curtidas
FROM posts
LEFT JOIN curtidas ON posts.id = curtidas.post_id
GROUP BY posts.topico
ORDER BY total_curtidas DESC
";

$result = $conn->query($sql);

// Criar arrays para o JS
$topicos = [];
$curtidas = [];

while ($row = $result->fetch_assoc()) {
    $topicos[] = $row['topico'];
    $curtidas[] = $row['total_curtidas'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gráfico de Curtidas por Gênero</title>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: linear-gradient(#f1f1f1, #e4e4e4);
            padding: 40px;
        }
        .container {
            width: 85%;
            margin: auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 6px 18px #00000022;
        }
        h1 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 35px;
            color: #333;
        }
        canvas {
            max-height: 500px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📊 Curtidas Totais por Gênero de Tópico</h1>
    <canvas id="graficoCurtidas"></canvas>
</div>

<script>
    const ctx = document.getElementById('graficoCurtidas');

    // Paleta de cores suave automática
    const colors = [
        '#4e79a7', '#f28e2b', '#e15759', '#76b7b2',
        '#59a14f', '#edc949', '#af7aa1', '#ff9da7',
        '#9c755f', '#bab0ab'
    ];

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($topicos); ?>,
            datasets: [{
                label: 'Total de Curtidas',
                data: <?php echo json_encode($curtidas); ?>,
                backgroundColor: colors,
                borderRadius: 12,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,

            plugins: {
                legend: { display: false },

                tooltip: {
                    backgroundColor: "#333",
                    titleColor: "#fff",
                    bodyColor: "#fff",
                    borderWidth: 0,
                    padding: 10,
                },

                title: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: "#ddd"
                    },
                    title: {
                        display: true,
                        text: "Curtidas Totais",
                        font: { size: 14 }
                    }
                },
                x: {
                    grid: { display: false },
                    title: {
                        display: true,
                        text: "Gênero (Tópico)",
                        font: { size: 14 }
                    }
                }
            }
        }
    });
</script>

</body>
</html>
