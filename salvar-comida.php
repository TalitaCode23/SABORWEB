<?php
session_start();
include('conexao.php');

if(!isset($_SESSION['usuario'])) {
  header('Location: gerenciador.php');
  exit;
}

$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];

// Diretório onde a imagem vai ficar
$pasta = "uploads/";

// Criar pasta se não existir
if (!is_dir($pasta)) {
    mkdir($pasta, 0755, true);
}

// Pegando info da imagem
$nomeArquivo = basename($_FILES["imagem"]["name"]);
$targetFilePath = $pasta . time() . "_" . $nomeArquivo; // adiciona timestamp pra evitar nome duplicado

// Validar tipo da imagem (exemplo simples)
$tipoArquivo = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
$tiposPermitidos = array('jpg','jpeg','png','gif');

if(!in_array($tipoArquivo, $tiposPermitidos)) {
  die("Tipo de arquivo não permitido!");
}

// Move o arquivo pro servidor
if(move_uploaded_file($_FILES["imagem"]["tmp_name"], $targetFilePath)) {
  
  // Agora salva no banco, incluindo o caminho da imagem
  $sql = "INSERT INTO comidas (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)";
  $stmt = $mysqli->prepare($sql);
  $stmt->bind_param("ssds", $nome, $descricao, $preco, $targetFilePath);

  if($stmt->execute()) {
    header('Location: admin.php'); // volta pro painel depois de cadastrar
  } else {
    echo "Erro ao cadastrar: " . $stmt->error;
  }

} else {
  echo "Erro ao enviar a imagem.";
}
?>
