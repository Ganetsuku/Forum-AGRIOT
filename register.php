<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nome = $_POST['nome'];
  $email = $_POST['email'];
  $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
  $cnpj = $_POST['cnpj'];

  if (strlen($cnpj) == 14) {
    try {
      $sql = "INSERT INTO users (nome, email, senha, cnpj, nivel) VALUES ('$nome', '$email', '$senha', '$cnpj', 'usuario')";
      if ($conn->query($sql)) {
        header("Location: login.php");
        exit();
      }
    } catch (mysqli_sql_exception $e) {
      // Se o erro for de chave duplicada (e-mail já existente)
      if ($e->getCode() == 1062) {
        header("Location: erro_email.html");
        exit();
      } else {
        $erro = "Erro inesperado ao registrar: " . $e->getMessage();
      }
    }
  } else {
    $erro = "CNPJ inválido! Deve conter 14 dígitos.";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro - AGRIOT</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* ✨ animação suave do container */
    .container {
      animation: fadeIn 0.9s ease forwards;
      opacity: 0;
      transform: translateY(15px);
    }
    @keyframes fadeIn {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* botão de voltar */
    .btn-voltar {
      display: inline-block;
      background: linear-gradient(90deg, #0044cc, #00ccff);
      color: #fff;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: 600;
      margin-top: 15px;
      transition: 0.3s;
    }
    .btn-voltar:hover {
      background: linear-gradient(90deg, #0066ff, #33ddff);
      box-shadow: 0 0 10px rgba(0, 204, 255, 0.4);
    }
  </style>
</head>
<body>

  <nav>
    <div class="logo">🌐 AGRIOT</div>
    <ul>
      <li><a href="inicio.php">Início</a></li>
      <li><a href="login.php">Login</a></li>
    </ul>
  </nav>

  <div class="container">
    <h2>Criar Conta</h2>
    <form method="POST">
      <input type="text" name="nome" placeholder="Nome da Empresa" required>
      <input type="email" name="email" placeholder="E-mail" required>
      <input type="text" name="cnpj" placeholder="CNPJ (somente números)" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button type="submit">Cadastrar</button>
      <p>Já possui conta? <a href="login.php">Entrar</a></p>
      <?php if(isset($erro)): ?><p class="erro"><?= $erro; ?></p><?php endif; ?>
    </form>

    <div style="text-align:center;">
      <a href="inicio.php" class="btn-voltar">⬅ Voltar à Tela Inicial</a>
    </div>
  </div>

</body>
</html>
