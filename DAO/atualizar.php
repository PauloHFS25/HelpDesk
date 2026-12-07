<?php

namespace HelpDesk\Projeto\DAO;

class Atualizar
{
    public function atualizarCliente(Conexao $conexao, int $codigo, string $campo, string $novoDado)
    {
        try {
            $conn = $conexao->conectarCliente();
            $sql = "UPDATE cliente SET $campo = '$novoDado' WHERE codigo = '$codigo'";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                return "<br><br>Dado Atualizado com sucesso!";
            }

            return "<br><br>Não atualizado!";
        } catch (\Exception $erro) {
            return "<br><br>Algo deu errado <br>" . $erro->getMessage();
        }
    }
}
