<?php
    namespace HelpDesk\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/atualizar.php');

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\Atualizar;

    $conexao = new Conexao();
    $atualizar = new Atualizar();
    $mensagem = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar cliente</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <h1>Atualizar Cliente</h1>
    <form method="POST">
        <label>Código: </label>
        <input type="text" name="codigo" id="codigo"/><br><br>

        <label>Escolha uma das opções abaixo: </label>
        <select name="campo" id="campo">
            <option value="nome">Nome</option>
            <option value="CPF_CNPJ">CPF/CNPJ</option>
            <option value="telefone">Telefone</option>
            <option value="email">Email</option>
            <option value="senha">Senha</option>
            <option value="empresa">Empresa</option>
            <option value="data_cadastro">Data de Cadastro</option>
        </select><br><br>

        <label>Novo Dado: </label>
        <input type="text" name="novoDado" id="novoDado"/><br><br>

        <button type="submit">Atualizar</button>
    </form>

    <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty($_POST['codigo']) && isset($_POST['novoDado'])) {
                $codigo   = (int) $_POST['codigo'];
                $campo    = $_POST['campo'];
                $novoDado = $_POST['novoDado'];

                $mensagem = $atualizar->atualizarCliente($conexao, $codigo, $campo, $novoDado);
                echo $mensagem;
            } else {
                echo "<br>Preencha o código e o novo dado.";
            }
        }
    ?>
</body>
</html>