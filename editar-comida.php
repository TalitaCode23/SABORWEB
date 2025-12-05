<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header('Location: gerenciador.php');
    exit;
}

include 'conexao.php';

$id = intval($_GET['id']); // Segurança, sempre usa intval

$result = $mysqli->query("SELECT * FROM comidas WHERE id = $id");
$comida = $result->fetch_assoc();

if(isset($_POST['nome'])) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];

    $sql = "UPDATE comidas SET nome='$nome', descricao='$descricao', preco='$preco' WHERE id = $id";
    $mysqli->query($sql);
    header('Location: admin.php');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Comida</title>
<link rel="stylesheet" href="css/admin.css">
<link rel="shortcut icon" href="./img/saborweb.png" type="image/x-icon">
</head>
<body>
<div class="container">
<div class="editar-box">
  <h2>Editar Comida</h2>

  <!-- Mostrar imagem atual -->
  <?php if(!empty($comida['imagem'])): ?>
    <img src="<?php echo $comida['imagem']; ?>" alt="Imagem da comida" style="max-width:100%; border-radius:10px; margin-bottom:15px;">
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <input type="text" name="nome" value="<?php echo $comida['nome']; ?>" required>
    <textarea name="descricao" required><?php echo $comida['descricao']; ?></textarea>
    <input type="number" step="0.01" name="preco" value="<?php echo $comida['preco']; ?>" required>

    <input type="file" name="imagem" accept="image/*">
    <button type="submit">Salvar</button>
  </form>

  <a href="admin.php">Voltar</a>
</div>
</body>
</html>