<?php

session_start();
include_once('config.php');

if (isset($_POST['update'])) {

    $id = intval($_POST['id']);

    $nome = trim($_POST['nome']);
    $senha = trim($_POST['senha']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $genero = trim($_POST['genero']);
    $data_nascimento = trim($_POST['data_nascimento']);
    $cidade = trim($_POST['cidade']);
    $estado = trim($_POST['estado']);
    $endereco = trim($_POST['endereco']);

    // Validação do email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $_SESSION['msg'] = "Email inválido.";
        header('Location: edit.php?id=' . $id);
        exit();

    }

    // Prepared Statement
    $stmt = $conexao->prepare("UPDATE usuarios SET 
        nome = ?, 
        senha = ?, 
        email = ?, 
        telefone = ?, 
        genero = ?, 
        data_nascimento = ?, 
        cidade = ?, 
        estado = ?, 
        endereco = ?
        WHERE id = ?");

    $stmt->bind_param(
        "sssssssssi",
        $nome,
        $senha,
        $email,
        $telefone,
        $genero,
        $data_nascimento,
        $cidade,
        $estado,
        $endereco,
        $id
    );

    if ($stmt->execute()) {

        $_SESSION['msg'] = "Usuário atualizado com sucesso!";
        header('Location: sistema.php');
        exit();

    } else {

        $_SESSION['msg'] = "Erro ao atualizar usuário.";
        header('Location: edit.php?id=' . $id);
        exit();

    }

} else {

    header('Location: sistema.php');
    exit();

}

?>