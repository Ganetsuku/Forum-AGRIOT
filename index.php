<?php
session_start();
require 'db.php';
require 'helpers.php';

// Se não for logado nem visitante, redireciona
if (!isset($_SESSION['user_id']) && !isset($_SESSION['visitante'])) {
  header("Location: inicio.php");
  exit();
}

$visitante = isset($_SESSION['visitante']) && $_SESSION['visitante'] === true;

// Lista de tópicos disponíveis
$topicos = [
  "Treinamento",
  "Desmotivação",
  "Problemas com Senhas",
  "Comunicação Interna",
  "Infraestrutura",
  "Gestão de Acesso",
  "Atualizações e Patches",
  "Segurança Física",
  "Entre Outros"
];

// ------------ FILTRO POR TÓPICO ------------
$filtro = '';
if (!empty($_GET['topico'])) {
  $pesquisa = $conn->real_escape_string($_GET['topico']);
  $filtro = "WHERE posts.topico = '$pesquisa'";
}

// ------------ FILTRO DE ORDENAR ------------
$ordenar = "ORDER BY posts.id DESC"; // padrão

if (isset($_GET['ordenar']) && $_GET['ordenar'] == "curtidas") {
  $ordenar = "ORDER BY total_likes DESC, posts.id DESC";
}

$sql = "SELECT posts.*, users.nome AS autor,
       (SELECT COUNT(*) FROM curtidas WHERE curtidas.post_id = posts.id) AS total_likes
       FROM posts
       JOIN users ON posts.user_id = users.id
       $filtro
       $ordenar";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fórum AGRIOT 🌐</title>
  <link rel="stylesheet" href="CSS/style.css">
  <style>
    
    
    body {
      font-family: Arial, sans-serif;
      background: #0d1117;
      color: #e6edf3;
      margin: 0;
      padding: 0;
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
      max-width: 900px;
      margin: 40px auto;
      background: #161b22;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }
    h2 {
      text-align: center;
      color: #58a6ff;
      margin-bottom: 20px;
    }
    .banner-visitante {
      text-align: center;
      background: rgba(255,255,255,0.05);
      color: #c9d1d9;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 25px;
      border: 1px solid #30363d;
    }
    .search-box {
      text-align: center;
      margin-bottom: 30px;
    }
    .search-box select {
      padding: 10px;
      width: 60%;
      border-radius: 5px;
      border: none;
      outline: none;
      font-size: 1em;
      background: #0d1117;
      color: #e6edf3;
      margin-bottom: 8px;
    }
    .search-box button {
      padding: 10px 15px;
      background: #238636;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-left: 5px;
      transition: 0.3s;
    }
    .search-box button:hover {
      background: #2ea043;
    }
    .post {
      background: #0d1117;
      border: 1px solid #30363d;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      transition: 0.3s;
    }
    .post:hover {
      border-color: #58a6ff;
    }
    .post small {
      display: block;
      color: #8b949e;
      margin-top: 10px;
    }
    .like-btn {
      background: #238636;
      border: none;
      padding: 7px 12px;
      border-radius: 6px;
      cursor: pointer;
      color: white;
      font-weight: bold;
      margin-bottom: 10px;
      margin-top: 10px;
      transition: 0.3s;
    }
    .like-btn:hover {
      background: #2ea043;
    }
    .resposta {
      margin-left: 20px;
      background: #161b22;
      border-left: 3px solid #58a6ff;
      padding: 10px;
      border-radius: 5px;
      margin-top: 10px;
    }
    .resposta small {
      color: #8b949e;
    }
    form.responder {
      margin-top: 10px;
      display: flex;
      flex-direction: column;
    }
    form.responder textarea {
      resize: none;
      padding: 10px;
      border-radius: 5px;
      border: none;
      margin-bottom: 10px;
      background: #0d1117;
      color: #e6edf3;
    }
    form.responder label {
      display: flex;
      align-items: center;
      gap: 5px;
      font-size: 0.9em;
      color: #c9d1d9;
      margin-bottom: 8px;
    }
    form.responder button {
      align-self: flex-end;
      background: #238636;
      border: none;
      color: white;
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }
    form.responder button:hover {
      background: #2ea043;
    }
  </style>
</head>
<body>
  <nav>
  <div class="logo">Fórum AGRIOT 🌐</div>
  <ul>
    <li><a href="inicio.php">Início</a></li>

    <?php if (!$visitante): ?>
      
      <li><a href="new_post.php">Novo Tópico</a></li>

      <li><a href="relatorio_grafico.php">Gráficos</a></li>

      <li><a href="relatorio.php">📊 Relatório</a></li>

      <?php if ($_SESSION['nivel'] == 'admin'): ?>
        <li><a href="admin.php">Painel Admin</a></li>
      <?php endif; ?>

      <li><a href="logout.php">Sair</a></li>

    <?php else: ?>

      <li><a href="logout_visitante.php">Sair</a></li>

    <?php endif; ?>
  </ul>
</nav>


  <div class="container">
    <h2>Discussões sobre IoT e Segurança</h2>

    <?php if ($visitante): ?>
      <div class="banner-visitante">
        ⚠️ Você está acessando como <strong>visitante</strong>. Faça login para criar ou responder tópicos.
      </div>
    <?php endif; ?>

    <div class="search-box">
      <form method="GET" action="">
        <select name="topico">
          <option value="">Todos os Tópicos</option>
          <?php foreach ($topicos as $t): ?>
            <option value="<?= $t ?>" <?= (!empty($_GET['topico']) && $_GET['topico'] == $t) ? 'selected' : '' ?> >
              <?= $t ?>
            </option>
          <?php endforeach; ?>
        </select>

        <!-- SELECT EXTRA PARA ORDENAR -->
        <select name="ordenar">
          <option value="">Mais Recentes</option>
          <option value="curtidas" <?= (isset($_GET['ordenar']) && $_GET['ordenar']=="curtidas") ? 'selected' : '' ?>>
            Mais Curtidos
          </option>
        </select>

        <button type="submit">Filtrar</button>
      </form>
    </div>

    <?php while($row = $result->fetch_assoc()): ?>
      <div class="post">
        <h3>
          <?= htmlspecialchars($row['titulo']); ?> 
          <small>(<?= !empty($row['topico']) ? htmlspecialchars($row['topico']) : 'Entre Outros'; ?>)</small>
        </h3>
        <p><?= nl2br(htmlspecialchars($row['conteudo'])); ?></p>
        <small>Autor: <?= $row['anonimo'] ? 'Anônimo' : htmlspecialchars($row['autor']); ?></small>

        <?php
          $post_id = $row['id'];
          $likes = $row['total_likes'];

          $ja_curtiu = false;
          if (isset($_SESSION['user_id'])) {
              $uid = $_SESSION['user_id'];
              $check = $conn->query("SELECT * FROM curtidas WHERE user_id=$uid AND post_id=$post_id");
              $ja_curtiu = $check->num_rows > 0;
          }
        ?>

        <?php if (!$visitante): ?>
          <button class="like-btn" data-id="<?= $post_id ?>">
            ❤️ <?= $ja_curtiu ? 'Descurtir' : 'Curtir' ?> (<?= $likes ?>)
          </button>
        <?php else: ?>
          <p style="color:#8b949e;">🔒 Faça login para curtir.</p>
        <?php endif; ?>

        <?php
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
          </div>
        <?php endwhile; ?>

        <?php if (!$visitante): ?>
          <form class="responder" method="POST" action="responder.php">
            <textarea name="conteudo" rows="3" placeholder="Escreva sua resposta..." required></textarea>
            <label><input type="checkbox" name="anonimo"> Responder anonimamente</label>
            <input type="hidden" name="post_id" value="<?= $post_id; ?>">
            <button type="submit">Responder</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>

<script>
document.addEventListener("click", async function(e){
  // pega o botão mesmo se o clique for no emoji/texto
  const btn = e.target.closest(".like-btn");
  if (!btn) return;

  try {
    const postId = btn.getAttribute("data-id");
    if (!postId) {
      console.log("like-btn sem data-id");
      return;
    }

    // ---- localizar/garantir spans ----
    let textSpan = btn.querySelector(".like-text");
    let countSpan = btn.querySelector(".like-count");

    // Se não existir spans (versão antiga), tenta extrair e criar
    if (!textSpan || !countSpan) {
      // tenta extrair algo tipo: "❤️ Descurtir (12)" ou "❤️ Curtir (3)"
      const raw = btn.innerText || btn.textContent || "";
      // extrai texto entre coração e parênteses
      const textMatch = raw.match(/❤️\s*([^\(]+)/);
      const numMatch = raw.match(/\((\d+)\)/);
      const textVal = textMatch ? textMatch[1].trim() : (btn.innerText.split("(")[0].replace("❤️","").trim() || "Curtir");
      const numVal = numMatch ? parseInt(numMatch[1]) : 0;

      // limpar e inserir spans
      btn.innerHTML = `❤️ <span class="like-text">${textVal}</span> (<span class="like-count">${numVal}</span>)`;
      textSpan = btn.querySelector(".like-text");
      countSpan = btn.querySelector(".like-count");
    }

    // pega estado atual por atributo (se tiver) ou por texto
    let curtiu = btn.getAttribute("data-curtiu");
    if (curtiu === null) {
      curtiu = (textSpan.textContent.toLowerCase().includes("descurtir")) ? "1" : "0";
    }
    curtiu = String(curtiu) === "1";
    let likes = parseInt(btn.getAttribute("data-likes") ?? countSpan.textContent ?? "0");
    if (isNaN(likes)) likes = 0;

    // opcional: bloquear clique rápido (debounce visual)
    if (btn.dataset.block === "1") return;
    btn.dataset.block = "1";

    // Faz a requisição
    const res = await fetch("curtir.php", {
      method: "POST",
      headers: {"Content-Type":"application/x-www-form-urlencoded"},
      body: "post_id=" + encodeURIComponent(postId)
    });

    const respText = (await res.text()).trim().toLowerCase();
    console.log("curtir.php ->", JSON.stringify(respText));

    if (respText === "curtido") {
      likes++;
      curtiu = true;
      textSpan.textContent = "Descurtir";
    } else if (respText === "descurtido") {
      likes = Math.max(0, likes - 1);
      curtiu = false;
      textSpan.textContent = "Curtir";
    } else {
      // retorno inesperado — mostra no console e sai sem quebrar
      console.warn("Retorno inesperado de curtir.php:", respText);
    }

    // atualiza DOM e atributos
    countSpan.textContent = likes;
    btn.setAttribute("data-likes", String(likes));
    btn.setAttribute("data-curtiu", curtiu ? "1" : "0");

    // pequeno efeito visual
    btn.style.transform = "scale(1.08)";
    setTimeout(()=> btn.style.transform = "", 140);

    // libera clique
    delete btn.dataset.block;

  } catch (err) {
    console.error("Erro ao curtir:", err);
    // garante que atributo block seja removido em caso de erro
    if (btn) delete btn.dataset.block;
  }
});
</script>


</body>
</html>
