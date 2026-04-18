<?php
include "conexao.php";

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    die("ID invalido.");
}

$sql = $conn->prepare("DELETE FROM livros WHERE Id = ?");

if (!$sql) {
    die("Erro ao preparar remocao: " . $conn->error);
}

$sql->bind_param("i", $id);

if ($sql->execute()) {
    $sql->close();
    header("Location: index.php");
    exit;
}

die("Erro ao remover livro: " . $sql->error);
?>
