<!-- CONEXÃO COM O BANCO DE DADOS -->

<?php

# DEFINIÇÃO DOS PARÂMETROS DE ACESSO AO BANCO
$host = "localhost";
$user = "root";
$password = "sua_senha_aqui"; // ajuste conforme a configuração do seu banco de dados
$database = "controle_atd_db";

# EXECUTA A FUNÇÃO QUE REALIZA A CONEXÃO COM O BANCO (utilizando os parâmetros fornecidos)
$conexao = mysqli_connect($host, $user, $password, $database);

# DESATIVA A EXIBIÇÃO DE ERROS DO MSQLI
mysqli_report(MYSQLI_REPORT_OFF);


# CONDIÇÃO QUE VERIFICA SE OCORREU ERRO NA CONEXÃO COM O BANCO
// caso ocorra, a execução do sistema é interrompida e o usuário recebe uma mensagem de erro
if (!$conexao) {
    die('Erro ao conectar com o banco de dados. <br>Erro: ' . mysqli_connect_error());
}

?>