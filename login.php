<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SENAI | LOGIPRO - Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ícone -->
    <link rel="shortcut icon" type="image/png" href="favicon.ico">

    <!-- CSS -->
    <link rel="stylesheet" href="loginEstilo.css">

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

            <a href="index.php" class="btn btn-primary me-3">
                Página Inicial
            </a>

            <a href="home.php" class="btn btn-warning me-3">
                Sistema CRUD
            </a>

        </div>

    </nav>

    <!-- Logo -->
    <div class="logoSistema">

        <img src="Logo-SENAI.png" alt="Logo SENAI">

    </div>

    <!-- Formulário -->
    <div class="teste">

        <h1>Entrar:</h1>

        <?php
        session_start();

        if (isset($_SESSION['msg'])) {

            echo "<p style='color:red; font-weight:bold;'>".$_SESSION['msg']."</p>";
            unset($_SESSION['msg']);

        }
        ?>

        <form action="testLogin.php" method="POST">

            <input 
                type="email" 
                name="email" 
                placeholder="E-mail"
                required
            >

            <br><br>

            <input 
                type="password" 
                name="senha" 
                placeholder="Senha"
                required
            >

            <br><br>

            <input 
                class="inputSubmit" 
                type="submit" 
                name="submit" 
                value="Entrar"
            >

        </form>

    </div>

</body>

</html>