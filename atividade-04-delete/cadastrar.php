<?php
include "conexao.php";

$titulo = trim($_POST["titulo"] ?? "");
$autor = trim($_POST["autor"] ?? "");

if ($titulo === "" || $autor === "") {
    die("Preencha titulo e autor.");
}

$sql = $conn->prepare("INSERT INTO livros (Nome, Autor, Status) VALUES (?, ?, 1)");

if (!$sql) {
    die("Erro ao preparar cadastro: " . $conn->error);
}

$sql->bind_param("ss", $titulo, $autor);

if ($sql->execute()) {
    $sql->close();
    header("Location: index.php");
    exit;
}

die("Erro ao cadastrar livro: " . $sql->error);
?>
