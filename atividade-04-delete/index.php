<?php
include "recuperar.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atividade 04 - Remocao</title>
</head>
<body>
    <?php include "cabecalho-lista.html"; ?>

    <p><a href="form-cadastro.php">Cadastrar novo livro</a></p>

    <table border="1" cellpadding="8">
        <tr>
            <th>Codigo</th>
            <th>Titulo</th>
            <th>Autor</th>
            <th>Acoes</th>
        </tr>

        <?php if ($resultado->num_rows > 0): ?>
            <?php while ($linha = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($linha["id"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($linha["titulo"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($linha["autor"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td>
                        <a href="form-update.php?id=<?php echo urlencode($linha["id"]); ?>">Atualizar</a>
                        |
                        <a href="confirmar-remocao.php?id=<?php echo urlencode($linha["id"]); ?>">Remover</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">Nenhum livro encontrado.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
