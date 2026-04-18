<?php
include "conexao.php";

$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    die("ID invalido.");
}

$sql = $conn->prepare("SELECT Id AS id, Nome AS titulo, Autor AS autor FROM livros WHERE Id = ?");

if (!$sql) {
    die("Erro ao preparar busca: " . $conn->error);
}

$sql->bind_param("i", $id);
$sql->execute();
$resultado = $sql->get_result();
$livro = $resultado->fetch_assoc();
$sql->close();

if (!$livro) {
    die("Livro nao encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Remocao</title>
</head>
<body>
    <h1>Remover livro</h1>

    <p>Tem certeza que deseja remover este livro?</p>
    <p>
        <strong><?php echo htmlspecialchars($livro["titulo"], ENT_QUOTES, "UTF-8"); ?></strong><br>
        <?php echo htmlspecialchars($livro["autor"], ENT_QUOTES, "UTF-8"); ?>
    </p>

    <form action="remover.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($livro["id"], ENT_QUOTES, "UTF-8"); ?>">
        <button type="submit">Sim, remover</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>
