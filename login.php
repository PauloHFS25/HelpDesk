<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HelpDesk</title>
    <link rel="stylesheet" href="estilo/estilo.css">
</head>
<body class="tela-login">

    <div class="caixa-login">
        <h1>Login</h1>
        <form action="index.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit" name="enviar">Enviar</button>
        </form>
    </div>

     <?php?>
    <h1>Bem-Vindo!</h1><br><br><br>
    <button><a href="Telas Clientes/cadastrarCliente.php">Cadastrar cliente</a></button><br><br>
    <button><a href="Telas Clientes/consultarCliente.php">Consultar cliente</a></button><br><br>
    <button><a href="Telas Clientes/atualizarCliente.php">Atualizar cliente</a></button><br><br>
    <button><a href="Telas Clientes/excluirCliente.php">Excluir cliente</a></button><br><br>
    <button><a href="Telas Funcionarios/cadastrarFuncionario.php">Cadastrar funcionário</a></button><br><br>
    <button><a href="Telas Funcionarios/consultarFuncionario.php">Consultar funcionário</a></button><br><br>
    <button><a href="Telas Funcionarios/atualizarFuncionario.php">Atualizar funcionário</a></button><br><br>
    <button><a href="Telas Funcionarios/excluirFuncionario.php">Excluir funcionário</a></button><br><br>

</body>
</html>
