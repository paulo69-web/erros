<?php

session_start();
include_once('config.php');

if (isset($_GET['id']) && !empty($_GET['id'])) {

    $id = intval($_GET['id']);

    $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user_data = $result->fetch_assoc();

        $nome = $user_data['nome'];
        $senha = $user_data['senha'];
        $email = $user_data['email'];
        $telefone = $user_data['telefone'];
        $sexo = $user_data['genero'];
        $data_nasc = $user_data['data_nascimento'];
        $cidade = $user_data['cidade'];
        $estado = $user_data['estado'];
        $endereco = $user_data['endereco'];

    } else {

        header('Location: sistema.php');
        exit();

    }

} else {

    header('Location: sistema.php');
    exit();

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Usuário | LOGIPRO</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
            min-height: 100vh;
            margin: 0;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pagina {
            width: 100%;
            max-width: 900px;
        }

        .topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .titulo {
            margin: 0;
            font-size: 24px;
            color: #f8fafc;
        }

        .voltar {
            color: white;
            text-decoration: none;
            background-color: #2563eb;
            padding: 9px 16px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .voltar:hover {
            background-color: #1d4ed8;
        }

        .box {
            width: 100%;
            background: rgba(255, 255, 255, 0.08);
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
        }

        fieldset {
            border: 2px solid #3b82f6;
            border-radius: 12px;
            padding: 18px;
        }

        legend {
            background-color: #2563eb;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 16px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px 18px;
        }

        .inputBox {
            width: 100%;
        }

        .labelInput {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #dbeafe;
            font-size: 14px;
        }

        .inputUser,
        input[type="date"] {
            width: 100%;
            padding: 10px;
            border: none;
            outline: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .genero-box {
            grid-column: span 2;
            background: rgba(255, 255, 255, 0.07);
            padding: 12px;
            border-radius: 10px;
        }

        .genero-box p {
            font-weight: bold;
            color: #dbeafe;
            margin: 0 0 8px 0;
            font-size: 14px;
        }

        .genero-opcoes {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .genero-opcoes label {
            cursor: pointer;
        }

        .botoes {
            display: flex;
            gap: 12px;
            margin-top: 18px;
        }

        .btn-atualizar {
            flex: 1;
            background-color: #22c55e;
            border: none;
            padding: 12px;
            border-radius: 10px;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-atualizar:hover {
            background-color: #16a34a;
            transform: translateY(-2px);
        }

        .btn-cancelar {
            flex: 1;
            text-align: center;
            background-color: #475569;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-cancelar:hover {
            background-color: #334155;
            transform: translateY(-2px);
        }

        @media (max-width: 700px) {

            body {
                align-items: flex-start;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .genero-box {
                grid-column: span 1;
            }

            .genero-opcoes {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .topo {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }

            .botoes {
                flex-direction: column;
            }

        }

    </style>

</head>

<body>

    <div class="pagina">

        <div class="topo">

            <h1 class="titulo">Editar Usuário</h1>

            <a href="sistema.php" class="voltar">
                Voltar
            </a>

        </div>

        <div class="box">

            <form action="saveEdit.php" method="POST">

                <fieldset>

                    <legend>
                        <b>Formulário de Edição</b>
                    </legend>

                    <div class="form-grid">

                        <div class="inputBox">
                            <label for="nome" class="labelInput">Nome completo</label>

                            <input type="text"
                            name="nome"
                            id="nome"
                            class="inputUser"
                            value="<?php echo $nome; ?>"
                            required>
                        </div>

                        <div class="inputBox">
                            <label for="senha" class="labelInput">Senha</label>

                            <input type="text"
                            name="senha"
                            id="senha"
                            class="inputUser"
                            value="<?php echo $senha; ?>"
                            required>
                        </div>

                        <div class="inputBox">
                            <label for="email" class="labelInput">Email</label>

                            <input type="email"
                            name="email"
                            id="email"
                            class="inputUser"
                            value="<?php echo $email; ?>"
                            required>
                        </div>

                        <div class="inputBox">
                            <label for="telefone" class="labelInput">Telefone</label>

                            <input type="text"
                            name="telefone"
                            id="telefone"
                            class="inputUser"
                            value="<?php echo $telefone; ?>"
                            required>
                        </div>

                        <div class="inputBox">
                            <label for="data_nascimento" class="labelInput">
                                Data de Nascimento
                            </label>

                            <input type="date"
                            name="data_nascimento"
                            id="data_nascimento"
                            value="<?php echo $data_nasc; ?>"
                            required>
                        </div>

                        <div class="inputBox">
                            <label for="cidade" class="labelInput">Cidade</label>

                            <input type="text"
                            name="cidade"
                            id="cidade"
                            class="inputUser"
                            value="<?php echo $cidade; ?>"
                            required>
                        </div>

                        <div class="inputBox">
                            <label for="estado" class="labelInput">Estado</label>

                            <input type="text"
                            name="estado"
                            id="estado"
                            class="inputUser"
                            value="<?php echo $estado; ?>"
                            required>
                        </div>

                        <div class="inputBox">
                            <label for="endereco" class="labelInput">Endereço</label>

                            <input type="text"
                            name="endereco"
                            id="endereco"
                            class="inputUser"
                            value="<?php echo $endereco; ?>"
                            required>
                        </div>

                        <div class="genero-box">

                            <p>Gênero</p>

                            <div class="genero-opcoes">

                                <div>
                                    <input type="radio"
                                    id="feminino"
                                    name="genero"
                                    value="feminino"
                                    <?php echo ($sexo == 'feminino') ? 'checked' : ''; ?>
                                    required>

                                    <label for="feminino">Feminino</label>
                                </div>

                                <div>
                                    <input type="radio"
                                    id="masculino"
                                    name="genero"
                                    value="masculino"
                                    <?php echo ($sexo == 'masculino') ? 'checked' : ''; ?>
                                    required>

                                    <label for="masculino">Masculino</label>
                                </div>

                                <div>
                                    <input type="radio"
                                    id="outro"
                                    name="genero"
                                    value="outro"
                                    <?php echo ($sexo == 'outro') ? 'checked' : ''; ?>
                                    required>

                                    <label for="outro">Outro</label>
                                </div>

                            </div>

                        </div>

                    </div>

                    <input type="hidden" name="id" value="<?php echo $id; ?>">

                    <div class="botoes">

                        <a href="sistema.php" class="btn-cancelar">
                            Cancelar
                        </a>

                        <input type="submit"
                        name="update"
                        class="btn-atualizar"
                        value="Atualizar">

                    </div>

                </fieldset>

            </form>

        </div>

    </div>

</body>

</html>