<?php

session_start();

if (
    isset($_POST['submit']) &&
    !empty($_POST['email']) &&
    !empty($_POST['senha'])
) {

    include_once('config.php');

    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    // Validação de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $_SESSION['msg'] = "Email inválido.";
        header('Location: login.php');
        exit();

    }

    // Prepared Statement
    $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $usuario = $result->fetch_assoc();

        // Verifica senha
        if ($senha == $usuario['senha']) {

            $_SESSION['email'] = $email;

            header('Location: sistema.php');
            exit();

        } else {

            $_SESSION['msg'] = "Senha incorreta.";
            header('Location: login.php');
            exit();

        }

    } else {

        $_SESSION['msg'] = "Usuário não encontrado.";
        header('Location: login.php');
        exit();

    }

} else {

    $_SESSION['msg'] = "Preencha todos os campos.";
    header('Location: login.php');
    exit();

}

?>