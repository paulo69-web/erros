<?php

session_start();

include_once('config.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['email'])) {

    header('Location: login.php');
    exit();

}

$logado = htmlspecialchars($_SESSION['email']);

// Pesquisa
if (!empty($_GET['search'])) {

    $pesquisa = "%" . trim($_GET['search']) . "%";

    $stmt = $conexao->prepare("SELECT * FROM usuarios 
    WHERE nome LIKE ? 
    OR email LIKE ?
    ORDER BY id DESC");

    $stmt->bind_param("ss", $pesquisa, $pesquisa);
    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $sql = "SELECT * FROM usuarios ORDER BY id DESC";
    $result = $conexao->query($sql);

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SISTEMA | LOGIPRO - CRUD</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ícone -->
    <link rel="shortcut icon" type="image/png" href="favicon.ico">

    <!-- CSS -->
    <link rel="stylesheet" href="sistemaEstilo.css">

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container-fluid">

            <span class="navbar-brand mb-0 h1">
                SISTEMA | LOGIPRO
            </span>

        </div>

        <div class="d-flex">

            <a href="sair.php" class="btn btn-outline-warning me-5">
                Sair
            </a>

        </div>

    </nav>

    <br>

    <!-- Mensagens -->
    <div class="container">

        <?php

        if (isset($_SESSION['msg'])) {

            echo "<div class='alert alert-info'>";
            echo $_SESSION['msg'];
            echo "</div>";

            unset($_SESSION['msg']);

        }

        ?>

        <h6>
            Bem-vindo, <u><?php echo $logado; ?></u>
        </h6>

    </div>

    <br>

    <!-- Pesquisa -->
    <div class="box-search d-flex justify-content-center gap-2">

        <form method="GET" action="sistema.php" class="d-flex gap-2">

            <input
                type="search"
                class="form-control"
                placeholder="Pesquisar usuário"
                name="search"
            >

            <button class="btn btn-primary" type="submit">
                Buscar
            </button>

        </form>

    </div>

    <!-- Tabela -->
    <div class="m-5">

        <table class="table table-bordered table-hover">

            <thead class="table-primary">

                <tr>
                    <th>ID</th>
                    <th>NOME</th>
                    <th>E-MAIL</th>
                    <th>TELEFONE</th>
                    <th>GÊNERO</th>
                    <th>DATA</th>
                    <th>CIDADE</th>
                    <th>ESTADO</th>
                    <th>ENDEREÇO</th>
                    <th>AÇÕES</th>
                </tr>

            </thead>

            <tbody>

                <?php

                while ($user_data = mysqli_fetch_assoc($result)) {

                    echo "<tr>";

                    echo "<td>" . htmlspecialchars($user_data['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($user_data['nome']) . "</td>";
                    echo "<td>" . htmlspecialchars($user_data['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($user_data['telefone']) . "</td>";
                    echo "<td>" . htmlspecialchars($user_data['genero']) . "</td>";
                    echo "<td>" . htmlspecialchars($user_data['data_nascimento']) . "</td>";
                    echo "<td>" . htmlspecialchars($user_data['cidade']) . "</td>";
                    echo "<td>" . htmlspecialchars($user_data['estado']) . "</td>";
                    echo "<td>" . htmlspecialchars($user_data['endereco']) . "</td>";

                    echo "<td>

                    <div style='display:flex; gap:5px;'>

                        <a class='btn btn-sm btn-primary'
                        href='edit.php?id={$user_data['id']}'>
                        Editar
                        </a>

                        <a class='btn btn-sm btn-danger'
                        href='delete.php?id={$user_data['id']}'
                        onclick='return confirm(\"Tem certeza que deseja excluir?\")'>
                        Excluir
                        </a>

                    </div>

                    </td>";

                    echo "</tr>";

                }

                ?>

            </tbody>

        </table>

    </div>

    <!-- Logo -->
    <div class="text-center mb-4">

        <img src="Logo-SENAI.png" width="120" alt="Logo SENAI">

    </div>

</body>

</html>