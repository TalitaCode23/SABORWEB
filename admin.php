<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header('Location: gerenciador.php');
    exit;
}

include 'conexao.php';

$result = mysqli_query($mysqli, "SELECT * FROM comidas");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Admin</title>
<style>
  body {
    background-color: #FFBD59;
    font-family: Arial;
    padding: 20px;
  }
  .container {
    background: white;
    padding: 20px;
    border-radius: 10px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
  }
  th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
  }
  th {
    background-color: #d35400;
    color: white;
  }
  a {
    text-decoration: none;
    color: white;
    background-color: #d35400;
    padding: 5px 10px;
    border-radius: 5px;
  }
  a:hover {
    background-color: #a94000;
  }
</style>
</head>
<body>

<div class="container">
  <h1>Bem-vindo, <?php echo $_SESSION['usuario']; ?>!</h1>
  <a href="cadastrar-comida.php">Cadastrar Nova Comida</a>
  <a href="index.php" style="background-color:red;">Sair</a>

  <h2>Lista de Comidas</h2>
  <table>
    <tr>
      <th>Imagem</th>
      <th>ID</th>
      <th>Nome</th>
      <th>Descrição</th>
      <th>Preço</th>
      <th>Função</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><img src="<?= $row['imagem'] ?>" alt="<?= htmlspecialchars($row['nome']) ?>" style="width:100px; border-radius: 8px;"></td>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nome']; ?></td>
        <td><?php echo $row['descricao']; ?></td>
        <td>R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></td>
        <td>
          <a href="editar-comida.php?id=<?php echo $row['id']; ?>">Editar</a>
          <a href="excluir-comida.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
        </td>
      </tr>
    <?php } ?>

  </table>
</div>

</body>
</html>
