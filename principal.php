<?php
include("valida.php");
include("conexão.php");

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Página Principal</title>
</head>
<body>
    <div class="page">
        <header class="topbar">
            <div>
                <h1>Bem-vindo à Página Principal</h1>
                <p class="welcome"><?= 'olá ' . $_SESSION['nome']; ?></p>
            </div>
            <a class="logout" href="sair.php">SAIR</a>
        </header>

        <div class="layout">
            <nav class="sidebar" aria-label="Navegação principal">
                <h2>Menu</h2>
                <a class="nav-link" href="cadastrousuario.php">Cadastrar usuários</a>
            </nav>

            <main class="content">
                <h2>Conteúdo da Página Principal</h2>
                
                <p>Esta é a lista de agendamentos.</p>

        <div class="table-wrap">
            <table class="tabela-agendamentos">
                <tr>
                    <th>NOME</th>
                    <th>CPF</th>                               
                    <th>DATA E HORÁRIO</th>
                    </tr>           
                <?php
                    $sql = "select * from usuarios";
                    $stmt = $conn->prepare($sql);
                    if ($stmt) {
                        $stmt->execute();
                        $result = $stmt->get_result();
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                 ?>
                
                            
                                <tr>
                                        <td><?= $row['nome']; ?></td>
                                        <td><?= $row['cpf']; ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($row['dataAgendamento'])); ?></td>
                                    
                                </tr>
                            <?php
                                    }
                                }
                            }
                            ?>
                        </table>
                    </div>
            </main>
        </div>
    </div>
</body>
</html>
