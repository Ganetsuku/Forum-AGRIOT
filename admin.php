<?php
session_start();
require 'db.php';

// Apenas administradores podem acessar
if (!isset($_SESSION['user_id']) || $_SESSION['nivel'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Deletar post
if (isset($_GET['delete_post'])) {
    $id = intval($_GET['delete_post']);
    $conn->query("DELETE FROM posts WHERE id = $id");
    header("Location: admin.php?msg=post_deleted");
    exit();
}

// Deletar resposta
if (isset($_GET['delete_reply'])) {
    $id = intval($_GET['delete_reply']);
    $conn->query("DELETE FROM respostas WHERE id = $id");
    header("Location: admin.php?msg=reply_deleted");
    exit();
}

// Buscar posts
$sql = "SELECT posts.*, users.nome AS autor 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel Administrativo - AGRIOT</title>
  <link rel="stylesheet" href="CSS/style.css">
  <style>
    body {
      background-color: #0d1117;
      color: #e6edf3;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    nav {
      background: #161b22;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #30363d;
    }
    nav h2 {
      color: #58a6ff;
      margin: 0;
      font-size: 1.4em;
    }
    .btn-voltar {
      background: #238636;
      color: #fff;
      padding: 10px 15px;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
      font-weight: bold;
    }
    .btn-voltar:hover {
      background: #2ea043;
    }
    .container {
      max-width: 950px;
      margin: 40px auto;
      background: #161b22;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0,0,0,0.4);
    }
    h3 {
      color: #58a6ff;
      border-bottom: 1px solid #30363d;
      padding-bottom: 5px;
    }
    .msg {
      text-align: center;
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 5px;
      font-weight: bold;
    }
    .msg.success {
      background: rgba(46,160,67,0.1);
      color: #2ea043;
      border: 1px solid #2ea043;
    }
    .post {
      background: #0d1117;
      border: 1px solid #30363d;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 25px;
      transition: 0.3s;
      position: relative;
    }
    .post:hover {
      border-color: #58a6ff;
    }
    .post small {
      color: #8b949e;
    }
    .delete-post {
      display: inline-block;
      background: #da3633;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      cursor: pointer;
      text-decoration: none;
      transition: 0.3s;
      font-size: 0.9em;
      margin-top: 10px;
      float: right;
    }
    .delete-post:hover {
      background: #f85149;
    }
    .delete-btn {
      background: transparent;
      color: #f85149;
      border: none;
      font-size: 0.85em;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: underline;
      margin-top: 5px;
      float: right;
    }
    .delete-btn:hover {
      color: #ff6b6b;
    }
    .resposta {
      margin-top: 10px;
      padding: 10px;
      border-left: 3px solid #58a6ff;
      background: #161b22;
      border-radius: 5px;
      clear: both;
    }
  </style>
</head>
<body>

  <nav>
    <h2>👑 Painel Administrativo - AGRIOT</h2>
    <a href="index.php" class="btn-voltar">⬅ Voltar ao Fórum</a>
  </nav>

  <div class="container">
    <h3>Gerenciamento de Postagens</h3>

    <?php if (isset($_GET['msg'])): ?>
      <?php if ($_GET['msg'] == 'post_deleted'): ?>
        <div class="msg success">🗑️ Post excluído com sucesso!</div>
      <?php elseif ($_GET['msg'] == 'reply_deleted'): ?>
        <div class="msg success">💬 Resposta excluída com sucesso!</div>
      <?php endif; ?>
    <?php endif; ?>

    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="post">
        <h4><?= htmlspecialchars($row['titulo']); ?> 
          <small>(<?= !empty($row['topico']) ? htmlspecialchars($row['topico']) : 'Entre Outros'; ?>)</small>
        </h4>
        <p><?= nl2br(htmlspecialchars($row['conteudo'])); ?></p>
        <small>Autor: <?= $row['anonimo'] ? 'Anônimo' : htmlspecialchars($row['autor']); ?></small>

        <a href="?delete_post=<?= $row['id']; ?>" class="delete-post" onclick="return confirm('Excluir este post e todas as respostas relacionadas?')">🗑️ Excluir Post</a>
        <div style="clear:both;"></div>

        <?php
          $post_id = $row['id'];
          $sql_respostas = "SELECT respostas.*, users.nome AS autor FROM respostas 
                            JOIN users ON respostas.user_id = users.id 
                            WHERE respostas.post_id = $post_id 
                            ORDER BY respostas.id ASC";
          $res = $conn->query($sql_respostas);
          while($r = $res->fetch_assoc()):
        ?>
          <div class="resposta">
            <p><?= nl2br(htmlspecialchars($r['conteudo'])); ?></p>
            <small><?= $r['anonimo'] ? 'Anônimo' : htmlspecialchars($r['autor']); ?> - <?= $r['data']; ?></small>
            <a href="?delete_reply=<?= $r['id']; ?>" class="delete-btn" onclick="return confirm('Excluir esta resposta?')">🗑️ Excluir Resposta</a>
            <div style="clear:both;"></div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endwhile; ?>
  </div>

</body>
</html>
