<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header('Location: gerenciador.php');
    exit;
}

include 'conexao.php';

if(isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sempre sanitize

    $stmt = $mysqli->prepare("DELETE FROM comidas WHERE id = ?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()) {
        header('Location: admin.php');
        exit;
    } else {
        echo "Erro ao excluir: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "ID não informado.";
}
?>
