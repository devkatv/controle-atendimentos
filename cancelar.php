<!-- CANCELAMENTO DE UM CHAMADO -->


<!-- OPERAÇÕES -->

<?php

# CHAMA O ARQUIVO DE CONEXÃO COM O BANCO DE DADOS
require 'conexao.php';

# RECEBE PELA URL O ID DO CHAMADO QUE SERÁ CANCELADO
$id = (int) $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $justificativa = $_POST['justificativa'];

    # COMANDO SQL PARA ALTERAR O STATUS DO CHAMADO PARA CANCELADO
    // a condição "AND chamado_status = 'Aberto'" garante que apenas chamados abertos possam ser cancelados
    $sql = "
    UPDATE Chamados
    SET
        chamado_status = 'Cancelado',
        chamado_cancelamento = '$justificativa'
    WHERE chamado_id = $id
    AND chamado_status = 'Aberto'
    ";

    # VERIFICA SE O UPDATE FOI EXECUTADO COM SUCESSO
    if (mysqli_query($conexao, $sql)) {

    # REDIRECIONA PARA A LISTAGEM APÓS O CANCELAMENTO
    header('Location: lista_chamados.php');
    exit;

    # CONDIÇÃO PARA OUTROS ERROS DE UPDATE NO BANCO
    } else {
        die('Erro ao cancelar chamado: ' . mysqli_error($conexao));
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
            <h3>Cancelamento de chamado</h3>

            <form method="POST">
                <label>Explique o motivo do cancelamento:</label><br>
                <textarea name="justificativa" required></textarea><br><br>

                <button type="submit">Confirmar cancelamento</button>

            </form>

            <!-- BOTÃO PARA RETORNAR -->
            <br>
            <a href="lista_chamados.php" class="btn">Voltar</a>
        </div>
    </body>
</html>