<?php
require_once __DIR__ . "/conexao.php";
require_once __DIR__ . "/functions.php";

// Recebe o ID pela URL e converte para inteiro.
$id_aluno = (int)($_GET["id"] ?? 0);

$mensagem_erro = "";

// Se o formulário foi enviado, atualiza os dados.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $cpf = trim($_POST["cpf"]);
    $curso = trim($_POST["curso"]);
    $login = trim($_POST["login"]);
    $senha = $_POST["senha"]; // Vazio = mantém a senha atual.
    if (atualizar_aluno($conexao, $id_aluno, $nome, $cpf, $curso, $login, $senha)) {
        header("Location: listar_alunos.php");
        exit;
    }
    $mensagem_erro = "Não foi possível atualizar.";
}

// Busca os dados atuais para preencher o formulário.
$resultado = buscar_aluno($conexao, $id_aluno);
$aluno = mysqli_fetch_assoc($resultado);
if (!$aluno) {
    die("Aluno não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar aluno</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1 style="text-align: center; color: #EA580C; font-size: 45px;">
        Editar aluno
    </h1>

    <form method="POST">
        <div class="formulario_professor">

            <?php if ($mensagem_erro !== "") { ?>
                <p><?= htmlspecialchars($mensagem_erro) ?></p>
                <br>
            <?php } ?>

            Nome:
            <input name="nome" value="<?= htmlspecialchars($aluno["nome"]) ?>" required>
            <br><br>

            CPF:
            <input name="cpf" value="" placeholder="Digite novamente o CPF" required>
            <br><br>

            Curso:
            <input name="curso" value="<?= htmlspecialchars($aluno["curso"]) ?>" required>
            <br><br>

            Login:
            <input name="login" value="<?= htmlspecialchars($aluno["login"]) ?>" required>
            <br><br>

            Nova senha:
            <input type="password" name="senha">
            <br><br>

            <small>Deixe a senha vazia para manter a atual.</small>
            <br><br>

            <button type="submit">Salvar alterações</button>
        </div>
    </form>

    <div class="inicio">
        <a href="index.php">Voltar ao início</a>
    </div>

</body>
</html>