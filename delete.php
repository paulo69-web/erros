<?php

session_start();
include_once('config.php');

if (isset($_GET['id']) && !empty($_GET['id'])) {

    $id = intval($_GET['id']);

    // Verifica se o usuário existe
    $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        // Deleta o usuário
        $stmtDelete = $conexao->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmtDelete->bind_param("i", $id);

        if ($stmtDelete->execute()) {
            $_SESSION['msg'] = "Usuário excluído com sucesso!";
        } else {
            $_SESSION['msg'] = "Erro ao excluir usuário.";
        }

    } else {
        $_SESSION['msg'] = "Usuário não encontrado.";
    }

} else {
    $_SESSION['msg'] = "ID inválido.";
}

header('Location: sistema.php');
exit();

?>