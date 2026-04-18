<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "sisbiblioteca";
$porta = 33306;

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $usuario, $senha, $banco, $porta);

if ($conn->connect_error) {
    die("Erro na conexao: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
