
<?php
require_once "conexao.php";
require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Captura os dados enviados pelo formulário.
    $nome = trim($_POST["nome"]);
    $cpf = trim($_POST["cpf"]);
    $curso = trim($_POST["curso"]);
    $login = trim($_POST["login"]);
    $senha = $_POST["senha"];

    // Executa o cadastro original do professor.
    if (gravar_professor($conexao, $nome, $cpf, $curso, $login, $senha)) {

        // Salva a foto na pasta uploads.
        $foto = enviar_foto(
            $_FILES["foto"],
            __DIR__ . "/uploads"
        );

        if ($foto !== false) {

            // Associa a foto ao professor cadastrado.
            $atualizou = atualizar_foto_professor(
                $conexao,
                md5($cpf),
                $foto
            );

            if ($atualizou) {
                echo "Professor cadastrado com foto!";
            } else {
                echo "Professor cadastrado, mas não foi possível associar a foto.";
            }

        } else {
            echo "Professor cadastrado, mas houve erro ao enviar a foto.";
        }

    } else {
        echo "Erro ao cadastrar professor.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Professor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1 style="text-align: center; color: #EA580C; font-size: 45px;">
        Cadastro de professor
    </h1>

    <form method="POST" enctype="multipart/form-data">

        <div class="formulario_professor">

            Nome:
            <input type="text" name="nome" required>
            <br><br>

            CPF:
            <input type="text" name="cpf" required>
            <br><br>

            Curso:
            <input type="text" name="curso" required>
            <br><br>

            Login:
            <input type="text" name="login" required>
            <br><br>

            Senha:
            <input type="password" name="senha" required>
            <br><br>

            Foto:
            <input type="file" name="foto"
            accept="image/jpeg,image/png,image/webp" required>
            <br><br>

            <button type="submit">Gravar professor</button>

        </div>
    </form>

    <div class="inicio">
        <a href="index.php">Voltar ao início</a>
    </div>

</body>
</html>
