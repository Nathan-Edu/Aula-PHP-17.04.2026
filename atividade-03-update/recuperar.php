<?php
include "conexao.php";

$sql = "SELECT Id AS id, Nome AS titulo, Autor AS autor FROM livros ORDER BY Id";
$resultado = $conn->query($sql);

if (!$resultado) {
    die("Erro na consulta: " . $conn->error);
}
?>
