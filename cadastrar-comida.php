<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header('Location: gerenciador.php');
    exit;
}

include 'conexao.php';

if(isset($_POST['nome'])) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];

    $sql = "INSERT INTO comidas (nome, descricao, preco) VALUES ('$nome', '$descricao', '$preco')";
    mysqli_query($conexao, $sql);
    header('Location: admin.php');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastrar Comida</title>
<link rel="shortcut icon" href="./img/saborweb.png" type="image/x-icon">
</head>
<style>
  body {
  background-color: #FFBD59;
  font-family: Arial, sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
}

.cadastro-box {
  background: white;
  padding: 30px;
  border-radius: 10px;
  width: 350px;
  box-shadow: 0 0 15px rgba(0,0,0,0.2);
}

.cadastro-box h2 {
  text-align: center;
  color: #d35400;
  margin-bottom: 20px;
}

.cadastro-box input[type="text"],
.cadastro-box input[type="number"],
.cadastro-box textarea,
.cadastro-box input[type="file"] { 
  width: 100%;
  padding: 10px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 1rem;
  resize: vertical;
  box-sizing: border-box;
}

.cadastro-box textarea {
  height: 80px;
}

.cadastro-box button {
  width: 100%;
  padding: 12px;
  background-color: #d35400;
  border: none;
  border-radius: 8px;
  color: white;
  font-weight: bold;
  font-size: 1.1rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.cadastro-box button:hover {
  background-color: #a94000;
}
a {
    display: block;
    margin-top: 10px;
    color: red;
    text-align: center;
  }
</style>
<body>
<div class="cadastro-box">
  <h2>Cadastrar Comida</h2>
  <form action="salvar-comida.php" method="POST" enctype="multipart/form-data">
  <input type="text" name="nome" placeholder="Nome da comida" required>
  <textarea name="descricao" placeholder="Descrição" required></textarea>
  <input type="number" step="0.01" name="preco" placeholder="Preço" required>
  <input type="file" name="imagem" accept="image/*" required>
  <button type="submit">Cadastrar</button>
</form>
<a href="admin.php">Voltar</a>
</div>
</body>
</html>
