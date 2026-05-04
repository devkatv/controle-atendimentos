<!-- INICIALIZAÇÃO DO ATENDIMENTO - CHECKIN DO CHAMADO -->


<!-- OPERAÇÕES -->

<?php

# CHAMA O ARQUIVO DE CONEXÃO COM O BANCO DE DADOS
require 'conexao.php';

# RECEBE PELA URL O ID DO CHAMADO QUE TERÁ SEU ATENDIMENTO INICIADO
$id = (int) $_GET['id'];

# COMANDO SQL PARA ATUALIZAR OS DADOS DO CHAMADO (data/hora de início do atendimento e alteração do status)
// OBS.: a linha "AND chamado_status = 'Aberto'" garante que só sejam iniciados atendimentos em chamados Abertos
$sql = "
    UPDATE Chamados
    SET
        chamado_checkin = NOW(),
        chamado_status = 'Em atendimento'
    WHERE chamado_id = $id
    AND chamado_status = 'Aberto'
";

# CONDIÇÃO QUE VERIFICA SE O UPDATE FOI FEITO COM SUCESSO
if (mysqli_query($conexao, $sql)) {

    # REDIRECIONA O NAVEGADOR PARA A PG LISTA CHAMADOS AUTOMATICAMENTE, APÓS INICIAR O ATENDIMENTO DO CHAMADO
    header('Location: lista_chamados.php');
    exit;

# CONDIÇÃO PARA OUTROS ERROS DE UPDATE NO BANCO    
} else {
    die('Erro ao iniciar atendimento: ' . mysqli_error($conexao));
}

?>