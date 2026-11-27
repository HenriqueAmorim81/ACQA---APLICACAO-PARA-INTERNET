<?php
include("valida.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Cadastro de Usuários e Agendamentos</title>
</head>
<body>
    <div class="page">
        <header class="topbar">
            <div>
                <h1>Cadastro de Usuários e Agendamentos</h1>
                <p class="welcome"><?= 'olá ' . $_SESSION['nome']; ?></p>
            </div>
            <a class="logout" href="sair.php">SAIR</a>
        </header>

        <div class="layout">
            <nav class="sidebar" aria-label="Navegação principal">
                <h2>Menu</h2>
                <a class="nav-link" href="principal.php">Voltar</a>
            </nav>

            <main class="content">
                <h2>Cadastro de usuários</h2>
                <p class="intro">Esta é a página de cadastro e agendamento do sistema.</p>

                <form class="user-form" method="post" action="inserirUsuario.php">
                    <div class="field">
                        <label >CPF</label>
                        <input type="text" name="cpf" maxlength="11" placeholder="Somente números">

                    </div>
                    <div class="field">
                        <label >Senha</label>
                        <input type="password" name="senha">
                    </div>
                    <div class="field">
                        <label >Nome</label>
                        <input type="text" name="nome">
                    </div>
                    <div class="field">
                        <label for="novo-agendamento">Data e horário</label>
                        <input  type="datetime-local" name="dataAgendamento">
                    </div>
                    <br>
                    <input type="submit" value="Enviar">
                </form>

                <section class="records">
                    <h3>Usuários cadastrados</h3>
                    <?php
                    include('conexão.php');
                    $sql = "select * from usuarios";
                    $stmt = $conn->prepare($sql);
                    ?>
                    <div class="table-wrap">
                        <table>
                            <tr>
                                <th>NOME</th>
                                <th>CPF</th>
                                <th>SENHA</th>
                                <th>DATA E HORÁRIO</th>
                                <th>ALTERAR</th>
                                <th>APAGAR</th>
                            </tr>
                            <?php
                            if ($stmt) {
                                $stmt->execute();
                                $result = $stmt->get_result();
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                            ?>
                                <tr>
                                    <form method="post" action="alterarUsuario.php">
                                        <input type="hidden" name="cpfanterior" value="<?= $row['cpf']; ?>">
                                        <td><input type="text" name="nome" value="<?= $row['nome']; ?>"></td>
                                        <td><input type="text" maxlength="11" name="cpf" value="<?= $row['cpf']; ?>"></td>
                                        <td><input type="text" name="senha" value="<?= $row['senha']; ?>"></td>
                                        <td><input type="datetime-local" name="dataAgendamento" value="<?= $row['dataAgendamento']; ?>"></td>
                                        <td><input type="submit" value="Alterar"></td>
                                    </form>
                                    <form method="post" action="apagarUsuario.php">
                                        <input type="hidden" name="cpf" value="<?= $row['cpf']; ?>">
                                        <td><input type="submit" value="Apagar"></td>
                                    </form>
                                </tr>
                            <?php
                                    }
                                }
                            }
                            ?>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
