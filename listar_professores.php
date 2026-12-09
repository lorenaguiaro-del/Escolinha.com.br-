
<?php
require_once "conexao.php";
require_once "functions.php";

// Consulta os professores incluindo a foto.
$resultado = listar_professores_com_foto($conexao);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="titulo_professor">Listar Professores</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<h1 class="listar_professor">Professores cadastrados</h1>

<table class="tabela_professor" border="1" cellpadding="8">

    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>CPF (MD5)</th>
        <th>Curso</th>
        <th>Login</th>
        <th>Foto</th>
        <th>Ações</th>
    </tr>

    <?php while ($professor = mysqli_fetch_assoc($resultado)) { ?>

    <tr>
        <td><?= $professor["id_professor"] ?></td>

        <td><?= htmlspecialchars($professor["nome"]) ?></td>

        <td><?= htmlspecialchars($professor["cpf"]) ?></td>

        <td><?= htmlspecialchars($professor["curso"]) ?></td>

        <td><?= htmlspecialchars($professor["login"]) ?></td>

        <!-- Foto -->
        <td>
            <?php if (!empty($professor["foto"])) { ?>

                <img src="uploads/<?= htmlspecialchars($professor["foto"]) ?>"
                     width="70"
                     height="70"
                     style="object-fit: cover; border-radius: 50%;">

            <?php } else { ?>

                Sem foto

            <?php } ?>
        </td>

        <!-- Ações -->
        <td>
            <a href="editar_professor.php?id=<?= $professor["id_professor"] ?>">
                Editar
            </a>

            |

            <a href="excluir_professor.php?id=<?= $professor["id_professor"] ?>"
               onclick="return confirm('Deseja excluir este professor?')">
                Excluir
            </a>
        </td>

    </tr>

    <?php } ?>

</table>

<div class="inicio">
    <a href="index.php">Voltar ao início</a>
    <a href="gravar_professor.php">Cadastrar novo professor</a>
</div>

</body>
</html>
