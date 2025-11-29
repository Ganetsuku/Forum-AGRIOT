<?php
session_start();

// Se o usuário já estiver logado, redireciona direto para o fórum
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Se clicar em "visitante"
if (isset($_GET['visitante'])) {
    $_SESSION['visitante'] = true;
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGRIOT</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            padding: 60px 45px;
            border-radius: 25px;
            text-align: center;
            box-shadow: 0 4px 25px rgba(0,0,0,0.4);
            width: 90%;
            max-width: 450px;
            animation: fadeIn 1.2s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .logo {
            font-size: 2.8rem;
            margin-bottom: 10px;
            font-weight: bold;
            color: #80ffdb;
            letter-spacing: 1px;
        }
        h2 {
            font-size: 1.2rem;
            font-weight: 400;
            color: #cdd6f4;
            margin-bottom: 30px;
        }
        p {
            font-size: 1rem;
            color: #cbd5e1;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        .btn {
            display: block;
            background: #4f6ef7;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            margin: 10px 0;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn:hover {
            background: #3d59c3;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.15);
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
        }
        footer {
            margin-top: 25px;
            font-size: 0.85rem;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🌐 AGRIOT</div>
        <h2>Plataforma Colaborativa de Segurança e Conectividade</h2>
        <p>
            O <strong>AGRIOT</strong> é um espaço de diálogo e cooperação entre empresas 
            e profissionais da área de tecnologia, voltado ao fortalecimento da 
            <strong>segurança da informação</strong> em um mundo cada vez mais conectado.
        </p>

        <a href="login.php" class="btn">Fazer Login</a>
        <a href="register.php" class="btn">Cadastrar-se</a>
        <a href="?visitante=true" class="btn btn-secondary">Entrar como Visitante</a>

        <footer>© 2025 AGRIOT — Conectividade e Segurança Inteligente</footer>
    </div>
</body>
</html>
