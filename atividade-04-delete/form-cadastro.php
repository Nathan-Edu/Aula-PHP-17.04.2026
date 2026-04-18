<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Livro</title>
</head>
<body>
    <h1>Cadastrar livro</h1>

    <form action="cadastrar.php" method="post">
        <p>
            <label for="titulo">Titulo:</label><br>
            <input type="text" id="titulo" name="titulo" maxlength="100" required>
        </p>

        <p>
            <label for="autor">Autor:</label><br>
            <input type="text" id="autor" name="autor" maxlength="50" required>
        </p>

        <button type="submit">Cadastrar</button>
        <a href="index.php">Voltar</a>
    </form>
</body>
</html>
