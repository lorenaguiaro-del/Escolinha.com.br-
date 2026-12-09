
<?php
require_once "conexao.php";
require_once "functions.php";

// Consulta os alunos incluindo o nome da foto.
$resultado = listar_alunos_com_foto($conexao);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Alunos</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<h1 class="listar_professor">Alunos cadastrados</h1>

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

    <?php while ($aluno = mysqli_fetch_assoc($resultado)) { ?>

    <tr>
        <td><?= $aluno["id_aluno"] ?></td>

        <td><?= htmlspecialchars($aluno["nome"]) ?></td>

        <td><?= htmlspecialchars($aluno["cpf"]) ?></td>

        <td><?= htmlspecialchars($aluno["curso"]) ?></td>

        <td><?= htmlspecialchars($aluno["login"]) ?></td>

        <!-- Foto -->
        <td>
            <?php if (!empty($aluno["foto"])) { ?>

                <img src="uploads/<?= htmlspecialchars($aluno["foto"]) ?>"
                     width="70"
                     height="70"
                     style="object-fit: cover; border-radius: 50%;">

            <?php } else { ?>

                Sem foto

            <?php } ?>
        </td>

        <!-- Ações -->
        <td>
            <a href="editar_aluno.php?id=<?= $aluno["id_aluno"] ?>">
                Editar
            </a>

            |

            <a href="excluir_aluno.php?id=<?= $aluno["id_aluno"] ?>"
               onclick="return confirm('Deseja excluir este aluno?')">
                Excluir
            </a>
        </td>

    </tr>

    <?php } ?>

</table>

<div class="inicio">
    <a href="index.php">Voltar ao início</a>
    <a href="gravar_aluno.php">Cadastrar novo aluno</a>
</div>

</body>
</html>
