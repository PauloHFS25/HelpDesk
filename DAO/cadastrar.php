<?php
    namespace HelpDesk\Projeto\DAO;
    use HelpDesk\Projeto\DAO\Conexao;

    class Cadastrar{
        public function cadastrarCliente(Conexao $conexao,
                                             string $nome,
                                             string $CPF_CNPJ,
                                             string $telefone,
                                             string $email,
                                             string $senha,
                                             string $empresa,
                                             string $data_cadastro)
        {
            try{
                $conn = $conexao->conectarCliente();//Conectando com o BD
                $sql    = "Insert into cliente(codigo, nome, CPF_CNPJ, telefone, email, senha, empresa, data_cadastro) 
                         values('','$nome', '$CPF_CNPJ','$telefone','$email', '$senha', '$empresa', '$data_cadastro')";//Comando para o BD
                $result = mysqli_query($conn,$sql);//Executar 

                //Avisar o usuário
                if($result){
                    return "<br><br>Cadastrado com sucesso!";
                }
                return "<br><br>Não Cadastrado";
            }catch(Exception $erro){
                echo "<br><br>Algo deu errado!<br><br>$erro";
            }
        }//fim do método cadastrar
    }//fim da classe
?>