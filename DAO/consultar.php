<?php

namespace HelpDesk\Projeto\DAO;

class Consultar
{
    public function consultarCliente(Conexao $conexao, int $codigo)
    {
        try {
            $conn = $conexao->conectarCliente();
            $sql = "SELECT * FROM cliente WHERE codigo = '$codigo'";
            $result = mysqli_query($conn, $sql);

            while ($dados = mysqli_fetch_array($result)) {
                if ($dados['codigo'] == $codigo) {
                    return "<br>Código: " . $dados['codigo'] .
                           "<br>Nome: " . $dados['nome'] .
                           "<br>CPF/CNPJ: " . $dados['CPF_CNPJ'] .
                           "<br>Telefone: " . $dados['telefone'] .
                           "<br>Email: " . $dados['email'] .
                           "<br>Senha: " . $dados['senha'] .
                           "<br>Empresa: " . $dados['empresa'] .
                           "<br>Data de Cadastro: " . $dados['data_cadastro'];
                }
            }

            return "<br>Cliente não encontrado.";
        } catch (\Exception $erro) {
            return "<br><br>Algo deu errado!<br><br>" . $erro->getMessage();
        }
    }
}