<?php

session_start();

if (isset($_POST['submit'])) {

    include_once('config.php');

    $nome = trim($_POST['nome']);
    $senha = trim($_POST['senha']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $genero = trim($_POST['genero']);
    $data_nascimento = trim($_POST['data_nascimento']);
    $cidade = trim($_POST['cidade']);
    $estado = trim($_POST['estado']);
    $endereco = trim($_POST['endereco']);

    // Validação de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $_SESSION['msg'] = "Email inválido.";
        header('Location: formulario.php');
        exit();

    }

    // Prepared Statement
    $stmt = $conexao->prepare("INSERT INTO usuarios 
    (nome, senha, email, telefone, genero, data_nascimento, cidade, estado, endereco)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "sssssssss",
        $nome,
        $senha,
        $email,
        $telefone,
        $genero,
        $data_nascimento,
        $cidade,
        $estado,
        $endereco
    );

    if ($stmt->execute()) {

        $_SESSION['msg'] = "Cadastro realizado com sucesso!";
        header('Location: login.php');
        exit();

    } else {

        $_SESSION['msg'] = "Erro ao cadastrar usuário.";
        header('Location: formulario.php');
        exit();

    }

}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SENAI | LOGIPRO - Cadastro</title>

    <link rel="shortcut icon" type="image/png" href="favicon.ico">
    <link rel="stylesheet" href="formularioEstilo.css">
</head>

<body>

<img src="Logo-SENAI.png" alt="Logo SENAI">

<b><a href="home.php">Voltar</a></b>

<div class="box">

    <form action="formulario.php" method="POST">

        <fieldset>

            <legend><b>Formulário de Cadastro</b></legend>

            <br>

            <div class="inputBox">
                <input type="text" name="nome" id="nome" class="inputUser" required>
                <label for="nome" class="labelInput">Nome completo</label>
            </div>

            <br><br>

            <div class="inputBox">
                <input type="password" name="senha" id="senha" class="inputUser" required>
                <label for="senha" class="labelInput">Senha</label>
            </div>

            <br><br>

            <div class="inputBox">
                <input type="email" name="email" id="email" class="inputUser" required>
                <label for="email" class="labelInput">Email</label>
            </div>

            <br><br>

            <div class="inputBox">
                <input type="tel" name="telefone" id="telefone" class="inputUser" required>
                <label for="telefone" class="labelInput">Telefone</label>
            </div>

            <p>Gênero:</p>

            <input type="radio" id="feminino" name="genero" value="feminino" required>
            <label for="feminino">Feminino</label>

            <br>

            <input type="radio" id="masculino" name="genero" value="masculino" required>
            <label for="masculino">Masculino</label>

            <br>

            <input type="radio" id="outro" name="genero" value="outro" required>
            <label for="outro">Outro</label>

            <br><br>

            <label for="data_nascimento">
                <b>Data de Nascimento</b>
            </label>

            <input type="date" name="data_nascimento" id="data_nascimento" required>

            <br><br>

            <div class="inputBox">
                <input type="text" name="cidade" id="cidade" class="inputUser" required>
                <label for="cidade" class="labelInput">Cidade</label>
            </div>

            <br><br>

            <div class="inputBox">
                <input type="text" name="estado" id="estado" class="inputUser" required>
                <label for="estado" class="labelInput">Estado</label>
            </div>

            <br><br>

            <div class="inputBox">
                <input type="text" name="endereco" id="endereco" class="inputUser" required>
                <label for="endereco" class="labelInput">Endereço</label>
            </div>

            <br><br>

            <input type="submit" name="submit" id="submit">

        </fieldset>

    </form>

</div>

</body>
</html>