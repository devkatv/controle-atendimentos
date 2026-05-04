<!-- FINALIZAÇÃO DO ATENDIMENTO - CHECKOUT DO CHAMADO -->


<!-- OPERAÇÕES -->

<?php

# CHAMA O ARQUIVO DE CONEXÃO COM O BANCO DE DADOS
require 'conexao.php';

# RECEBE PELA URL O ID DO CHAMADO 
// esse id já é informado ao sistema quando o usuário seleciona um chamado na página "Lista de chamados"
$id = (int) $_GET['id'];

# VERIFICA SE O FORMULÁRIO FOI ENVIADO PELO MÉTODO POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    # ATRIBUIÇÃO DE VARIÁVEL COM OS DADOS INSERIDOS NO FORM
    $solucao = $_POST['solucao'];

    # COMANDO SQL PARA ATUALIZAR OS DADOS DO CHAMADO (data/hora de término do atendimento, alteração do status e inserção do valor $solucao)
    // OBS.: a linha "AND chamado_status = 'Em atendimento'" Garante que só sejam finalizados chamados cujo atendimento já tenha sido iniciado
    $sql = "
        UPDATE Chamados
        SET
            chamado_checkout = NOW(),
            chamado_status = 'Finalizado', 
            chamado_solucao = '$solucao'
        WHERE chamado_id = $id
        AND chamado_status = 'Em atendimento' 
    ";
    
    # CONDIÇÃO QUE VERIFICA SE O UPDATE FOI FEITO COM SUCESSO
    if (mysqli_query($conexao, $sql)) {

        # REDIRECIONA O NAVEGADOR PARA A PG LISTA CHAMADOS AUTOMATICAMENTE, APÓS FINALIZAR O CHAMADO
        header('Location: lista_chamados.php');
        exit; // encerra execução do script da pg

    # CONDIÇÃO PARA OUTROS ERROS DE UPDATE NO BANCO
    } else {
        die('Erro ao finalizar atendimento: ' . mysqli_error($conexao)); // retorna o erro
    }

}

?>


<!-- HTML -->

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="css/conclusao_chamado.css">
    </head>
    <body>
        <div class="box_form">

            <h3>Finalizar atendimento</h3>
            <!-- FORMULÁRIO PARA INFORMAR A SOLUÇÃO APLICADA AO CHAMADO -->
            <form method="POST">

                <label>Solução aplicada:</label><br>
                <textarea name="solucao" required></textarea><br><br>

                <!-- BOTÃO PARA FINALIZAR O ATENDIMENTO -->
                <button  type="submit">Confirmar finalização</button>

            </form>

            <!-- BOTÃO PARA RETORNAR -->
            <br>
            <a href="lista_chamados.php" class="btn">Voltar</a>
        </div>
    </body>
</html>

