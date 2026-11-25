<?php
    namespace Clinica\Projeto;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Principal</title>
</head>
<body>
    <?php include('componentes/cabecalho.php'); ?>
    <h1>Bem-Vindo!</h1><br><br><br>
    <button><a href="telas/cadastrarCliente.php">Cadastrar cliente</a></button><br><br>
    <button><a href="telas/consultarCliente.php">Consultar cliente</a></button><br><br>
    <button><a href="telas/AtualizarCliente.php">Atualizar cliente</a></button><br><br>
    <button><a href="telas/ExcluirCliente.php">Excluir cliente</a></button><br><br>
</body>
</html>