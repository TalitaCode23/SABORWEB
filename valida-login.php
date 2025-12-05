<?php
session_start();
include 'conexao.php';

if (isset($_POST['usuario']) && isset($_POST['senha'])) {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $stmt = $mysqli->prepare("SELECT * FROM admin WHERE usuario = ? AND senha = ?");
    if (!$stmt) {
        die("Erro no prepare: " . $mysqli->error);
    }
    $stmt->bind_param("ss", $usuario, $senha);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $_SESSION['usuario'] = $usuario;
        header('Location: admin.php');
        exit;
    } else {
        echo "Usuário ou senha inválidos!";
    }
} else {
    echo "Por favor, preencha usuário e senha!";
}
?>
