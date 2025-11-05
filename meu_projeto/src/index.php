<?php
$servername = "db";
$username = "user"; // ou "user"
$password = "user123"; // ou "password"
$dbname = "usuarios_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Falha na conexão: " . $conn->connect_error);
}

$mensagem = "";
$tipo = "";

// 🧩 Excluir usuário (GET: ?delete=ID)
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
  $stmt->bind_param("i", $id);
  if ($stmt->execute()) {
    $mensagem = "Usuário excluído com sucesso! 🗑️";
    $tipo = "sucesso";
  } else {
    $mensagem = "Erro ao excluir usuário.";
    $tipo = "erro";
  }
  $stmt->close();
}

// 🧩 Cadastrar novo usuário (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nome'], $_POST['email'])) {
  $nome = trim($_POST['nome']);
  $email = trim($_POST['email']);

  if (!empty($nome) && !empty($email)) {
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
    if ($stmt) {
      $stmt->bind_param("ss", $nome, $email);
      if ($stmt->execute()) {
        $mensagem = "Usuário cadastrado com sucesso! 🎉";
        $tipo = "sucesso";
      } else {
        $mensagem = "Erro ao cadastrar usuário.";
        $tipo = "erro";
      }
      $stmt->close();
    }
  } else {
    $mensagem = "Preencha todos os campos antes de enviar.";
    $tipo = "erro";
  }
}

// 🧩 Buscar usuários
$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciamento de Usuários</title>
  <link rel="stylesheet" href="style.css">
  <script>
    // Mensagem some automaticamente
    setTimeout(() => {
      const msg = document.querySelector('.mensagem');
      if (msg) msg.classList.add('sumir');
    }, 3000);

    // Confirmação antes de excluir
    function confirmarExclusao(id) {
      if (confirm("Tem certeza que deseja excluir este usuário?")) {
        window.location.href = "?delete=" + id;
      }
    }
  </script>
</head>
<body>
  <header>
    <h1>👥 Gerenciamento de Usuários</h1>
  </header>

  <main>
    <section class="container">

      <?php if ($mensagem): ?>
        <div class="mensagem <?= $tipo ?>">
          <?= htmlspecialchars($mensagem) ?>
        </div>
      <?php endif; ?>

      <h2>Cadastrar novo usuário</h2>

      <form method="POST" class="formulario">
        <div class="campo">
          <label for="nome">Nome:</label>
          <input type="text" id="nome" name="nome" placeholder="Digite o nome" required>
        </div>
        <div class="campo">
          <label for="email">E-mail:</label>
          <input type="email" id="email" name="email" placeholder="Digite o e-mail" required>
        </div>
        <button type="submit">Cadastrar</button>
      </form>

      <h2>Usuários cadastrados</h2>

      <?php
      if ($result->num_rows > 0) {
        echo "<table>";
        echo "<thead><tr><th>ID</th><th>Nome</th><th>Email</th><th>Ações</th></tr></thead><tbody>";
        while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . $row["id"] . "</td>";
          echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
          echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
          echo "<td><button class='btn-excluir' onclick='confirmarExclusao(" . $row["id"] . ")'>Excluir</button></td>";
          echo "</tr>";
        }
        echo "</tbody></table>";
      } else {
        echo "<p class='vazio'>Nenhum usuário cadastrado 😕</p>";
      }
      $conn->close();
      ?>
    </section>
  </main>

  <footer>
    <p>Projeto PHP + MySQL + Docker 🐳</p>
  </footer>
</body>
</html>
