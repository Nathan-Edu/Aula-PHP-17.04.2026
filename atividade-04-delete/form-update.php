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
    <title>Atualizar Livro</title>
</head>
<body>
    <h1>Atualizar livro</h1>

    <form action="atualizar.php" method="post">
        <p>
            <label for="id">Codigo:</label><br>
            <input type="number" id="id" name="id" value="<?php echo htmlspecialchars($livro["id"], ENT_QUOTES, "UTF-8"); ?>" readonly>
        </p>

        <p>
            <label for="titulo">Titulo:</label><br>
            <input type="text" id="titulo" name="titulo" maxlength="100" value="<?php echo htmlspecialchars($livro["titulo"], ENT_QUOTES, "UTF-8"); ?>" required>
        </p>

        <p>
            <label for="autor">Autor:</label><br>
            <input type="text" id="autor" name="autor" maxlength="50" value="<?php echo htmlspecialchars($livro["autor"], ENT_QUOTES, "UTF-8"); ?>" required>
        </p>

        <button type="submit">Atualizar</button>
        <a href="index.php">Voltar</a>
    </form>
</body>
</html>
