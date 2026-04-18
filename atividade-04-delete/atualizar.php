<?php
include "conexao.php";

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
$titulo = trim($_POST["titulo"] ?? "");
$autor = trim($_POST["autor"] ?? "");

if (!$id || $titulo === "" || $autor === "") {
    die("Preencha todos os campos.");
}

$sql = $conn->prepare("UPDATE livros SET Nome = ?, Autor = ? WHERE Id = ?");

if (!$sql) {
    die("Erro ao preparar atualizacao: " . $conn->error);
}

$sql->bind_param("ssi", $titulo, $autor, $id);

if ($sql->execute()) {
    $sql->close();
    header("Location: index.php");
    exit;
}

die("Erro ao atualizar livro: " . $sql->error);
?>
