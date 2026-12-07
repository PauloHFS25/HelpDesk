<?php
    namespace HelpDesk\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $mensagem = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar cliente</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <h1>Consultar Cliente</h1>
    <form method="POST">
        <label>Informe o código que deseja procurar</label>
        <input type="text" id="codigo" name="codigo"/>
        <button type="submit">Consultar</button>
    </form>

    <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty($_POST['codigo'])) {
                $mensagem = $consultar->consultarCliente($conexao, (int) $_POST['codigo']);
                echo $mensagem;
            } else {
                echo "<br>Preencha o código";
            }
        }
    ?>

    <br><br>
    <a href="../index.php"><button type="button">Voltar</button></a>
</body>
</html>