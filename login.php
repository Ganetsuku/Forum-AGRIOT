<?php
session_start();
require 'db.php';

// Se o usuário estava navegando como visitante, limpa tudo antes do login
if (isset($_SESSION['visitante'])) {
  session_unset(); // remove variáveis da sessão
  session_destroy(); // destrói a sessão visitante
  session_start(); // inicia uma nova sessão limpa
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $senha = $_POST['senha'];

  $sql = "SELECT * FROM users WHERE email='$email'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($senha, $user['senha'])) {
      // Define nova sessão de usuário autenticado
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['nivel'] = $user['nivel'];
      $_SESSION['nome'] = $user['nome'];

      // Redireciona para o fórum
      header("Location: index.php");
      exit();
    } else {
      $erro = "Senha incorreta!";
    }
  } else {
    $erro = "Usuário não encontrado!";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - AGRIOT</title>
  <link rel="stylesheet" href="CSS/style.css">
  <style>
    body {
      background: #0d1117;
      color: #e6edf3;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .container {
      background: #161b22;
      padding: 40px 35px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      text-align: center;
      width: 350px;
    }
    h2 {
      color: #58a6ff;
      margin-bottom: 20px;
    }
    input {
      display: block;
      width: 100%;
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 5px;
      border: none;
      background: #0d1117;
      color: #e6edf3;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #238636;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #2ea043;
    }
    a {
      color: #58a6ff;
      text-decoration: none;
    }
    .erro {
      color: #ff7b72;
      font-size: 0.9em;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Entrar no AGRIOT</h2>
    <form method="POST">
      <input type="email" name="email" placeholder="E-mail" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button type="submit">Entrar</button>
      <?php if(isset($erro)): ?><p class="erro"><?= $erro; ?></p><?php endif; ?>
      <p>Não possui conta? <a href="register.php">Cadastre-se</a></p>
    </form>

    <p style="text-align:center; margin-top:15px;">
      <a href="inicio.php" style="
        color:#58a6ff; 
        text-decoration:none; 
        font-weight:bold;
        display:inline-block;
        background:rgba(255,255,255,0.1);
        padding:8px 15px;
        border-radius:8px;
        transition:0.3s;">
        ⬅ Voltar à Tela Inicial
      </a>
    </p>
  </div>
</body>
</html>
