<?php
session_start();
require 'db.php';
require 'helpers.php';

// Verifica login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $titulo = $conn->real_escape_string($_POST['titulo']);
  $conteudo = $conn->real_escape_string($_POST['conteudo']);
  $user_id = $_SESSION['user_id'];
  $anonimo = isset($_POST['anonimo']) ? 1 : 0;
  $topico = isset($_POST['topico']) ? $conn->real_escape_string($_POST['topico']) : 'Entre outros';

  $sql = "INSERT INTO posts (titulo, conteudo, user_id, anonimo, topico) 
          VALUES ('$titulo', '$conteudo', '$user_id', '$anonimo', '$topico')";
  if ($conn->query($sql)) {
    header("Location: index.php");
    exit();
  } else {
    $erro = "Erro ao criar tópico!";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Novo Tópico - Fórum IoT</title>
  <link rel="stylesheet" href="CSS/style.css">
  <style>
    body {
      background: #0d1117;
      font-family: Arial, sans-serif;
      color: #e6edf3;
      margin: 0;
    }
    nav {
      background: #161b22;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      border-bottom: 1px solid #30363d;
    }
    nav .logo {
      font-size: 1.4em;
      font-weight: bold;
      color: #58a6ff;
    }
    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }
    nav ul li a {
      color: #e6edf3;
      text-decoration: none;
      transition: 0.3s;
    }
    nav ul li a:hover {
      color: #58a6ff;
    }
    .container {
      max-width: 700px;
      margin: 40px auto;
      background: #161b22;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }
    h2 {
      text-align: center;
      color: #58a6ff;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    input, textarea, select {
      padding: 10px;
      border-radius: 5px;
      border: none;
      background: #0d1117;
      color: #e6edf3;
    }
    textarea {
      resize: none;
      height: 150px;
    }
    button {
      background: #238636;
      border: none;
      color: white;
      padding: 10px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #2ea043;
    }
    label {
      font-size: 0.9em;
    }
    .erro {
      color: #ff6b6b;
      text-align: center;
    }
  </style>
</head>
<body>
  <nav>
    <div class="logo">Fórum IoT</div>
    <ul>
      <li><a href="index.php">Início</a></li>
      <li><a href="logout.php">Sair</a></li>
    </ul>
  </nav>

  <div class="container">
    <h2>Criar Novo Tópico</h2>

    <form method="POST">
      <input type="text" name="titulo" placeholder="Título do problema" required>
      
      <select name="topico" required>
        <option value="">Selecione um tópico</option>
        <option value="Treinamento">Treinamento</option>
        <option value="Desmotivação">Desmotivação</option>
        <option value="Problemas com Senhas">Problemas com Senhas</option>
        <option value="Dispositivos IoT sem atualização">Dispositivos IoT sem atualização</option>
        <option value="Vazamento de dados">Vazamento de dados</option>
        <option value="Configuração incorreta de rede">Configuração incorreta de rede</option>
        <option value="Entre outros">Entre outros</option>
      </select>

      <textarea name="conteudo" placeholder="Descreva o problema encontrado..." required></textarea>

      <label><input type="checkbox" name="anonimo"> Postar de forma anônima</label>

      <button type="submit">Publicar</button>

      <?php if(isset($erro)): ?><p class="erro"><?= $erro; ?></p><?php endif; ?>
    </form>
  </div>
</body>
</html>
