<!-- PÁGINA DE VISUALIZAÇÃO DE UM CHAMADO -->


<!-- OPERAÇÕES -->

<?php

# CONEXÃO COM O BANCO DE DADOS
# (dentro de conexao.php foi estabelecida a variável $conexao, então não há necessidade de recrrá-la aqui)
require 'conexao.php'; 

# DEFINIÇÃO DO FUSO HORÁRIO (foi necessário adicionar pois o sistema estava calculando com 3h à frente)
date_default_timezone_set('America/Sao_Paulo');

# RECEBE PELA URL O ID DO CHAMADO
$id = (int) $_GET['id'];

# SCRIPT DA CONSULTA DOS CHAMADOS COM RETORNO DA PRIORIDADE E DO SETOR VINCULADOS A ELES (feito pelo JOIN)
$sql = "
    SELECT
        Chamados.chamado_id,
        Chamados.chamado_titulo,
        Chamados.chamado_descricao,
        Chamados.chamado_status,
        Chamados.chamado_abertura,
        Chamados.chamado_checkin,
        Chamados.chamado_checkout,
        Chamados.chamado_solucao,
        Chamados.chamado_cancelamento,
        Setores.setor_nome,
        Prioridades.priori_nome,
        Prioridades.priori_tempo_est
    FROM Chamados
    INNER JOIN Setores 
        ON Chamados.chamado_setor_id = Setores.setor_id
    INNER JOIN Prioridades
        ON Chamados.chamado_priori_id = Prioridades.priori_id
    WHERE Chamados.chamado_id = $id
";

# EXECUÇÃO DA CONSULTA
$resultado = mysqli_query($conexao, $sql); 

# VERIFICAÇÃO DO SUCESSO DA CONSULTA
if (!$resultado) { 
    die('Não foi possível visualizar o chamado ' .  $id . ': ' . mysqli_error($conexao)); 
}

$chamado = mysqli_fetch_assoc($resultado);

# VERIFICA SE O CHAMADO EXISTE
if (!$chamado) {
    die ('Chamado não encontrado.');
}

# VERIFICA SE O CHAMADO NÃO FOI CANCELADO
if ($chamado['chamado_status'] != 'Cancelado') {

    # CONDIÇÕES E CÁLCULOS PARA EXIBIR 1. TEMPO TOTAL EM ABERTO, 2. TEMPO TOTAL DE ATENDIMENTO 
    // E 3. TEMPO DESDE A ABERTURA ATÉ O SEU CHECKOUT

    # CÁLCULO 1. TEMPO TOTAL EM ABERTO (abertura do chamado até o checkin)
    // para mensurar quanto tempo o chamado ficou parado aguardando checkin
    if ($chamado['chamado_abertura'] && $chamado['chamado_checkin']) {

        $abertura = new DateTime($chamado['chamado_abertura']);
        $checkin = new DateTime($chamado['chamado_checkin']);
        $tempo_aberto = $abertura->diff($checkin);
        $horas_aberto = $tempo_aberto->h . 'h' . $tempo_aberto->i . 'min.';

    # CASO NÃO TENHA SOFRIDO CHECKIN AINDA
    } else {

        $abertura = new DateTime($chamado['chamado_abertura']);
        $agora = new DateTime();
        $tempo_aberto = $abertura->diff($agora);

        $horas_aberto = $tempo_aberto->h . 'h' . $tempo_aberto->i . 'min, aguardando checkin...';

    } 

    # CÁLCULO 2. TEMPO TOTAL DE ATENDIMENTO (do checkin ao checkout)
    if ($chamado['chamado_checkin'] && $chamado['chamado_checkout']) {

            $inicio_atend = new DateTime($chamado['chamado_checkin']);
            $fim_atend = new DateTime($chamado['chamado_checkout']);
            $tempo_atend = $inicio_atend->diff($fim_atend);
            $tempo_atendimento = $tempo_atend->h . 'h ' . $tempo_atend->i . 'min.';

    # CASO O ATENDIMENTO AINDA NÃO TENHA SIDO FINALIZADO, CALCULA O TEMPO DE ATENDIMENTO ATÉ O HORÁRIO ATUAL
    } elseif ($chamado['chamado_checkin']) {

        $inicio_atend = new DateTime($chamado['chamado_checkin']);
        $agora = new DateTime();
        $tempo_atend = $inicio_atend->diff($agora);
        $tempo_atendimento = $tempo_atend->h . 'h ' . $tempo_atend->i . 'min, em andamento.';

    } else {

        $tempo_atendimento = 'Não iniciado.';

    }

    # CALCULO 3. TEMPO TOTAL DA ABERTURA DO CHAMADO ATÉ O CHECKOUT
    // mensura o intervalo entre a criação do chamado e sua resolução
                
    $abertura = new DateTime($chamado['chamado_abertura']);

    if ($chamado['chamado_checkout']) {
        $fim = new DateTime($chamado['chamado_checkout']);     

    } else {
        $fim = new DateTime();
    }

    # faz a conversão ->days pela pois um chamado pode ficar aberto por mais de 24h (não ideal, mas ainda possível)
    $interv_abertura = $abertura->diff($fim);
    $horas_total = 
        ($interv_abertura->days * 24) + ($interv_abertura->h) + $interv_abertura->i / 60;
    
    if ($chamado['chamado_checkout']) {
        $tempo_total_chamado = 
    ($interv_abertura->days * 24) + ($interv_abertura->h) . 'h ' . $interv_abertura->i . 'min.';
    
    } else {
        $tempo_total_chamado = 
    ($interv_abertura->days * 24) + ($interv_abertura->h) . 'h ' . $interv_abertura->i . 'min, em andamento.';            

    }

    $limite_horas = $chamado['priori_tempo_est'];

    # ISSO JÁ FUNCIONA (lista_chamados) MAS MANTÉM NESSA PG POR FINS DE UI/UX
    if ($horas_total > $limite_horas) {
        $atrasado = true;

    } else {
        $atrasado = false;
    }

}
?>


<!-- HTML -->

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="css/ver_chamado.css">
    </head>
    <body>
        <div class="box_form">
            <h3>Detalhes do chamado</h3>


            <p><strong>ID:</strong> <?php echo $chamado['chamado_id']; ?></p>
            <p><strong>Título:</strong> <?php echo $chamado['chamado_titulo']; ?></p>
            <p><strong>Descrição:</strong> <?php echo $chamado['chamado_descricao']; ?></p>
            <p><strong>Setor:</strong> <?php echo $chamado['setor_nome']; ?></p>
            <p><strong>Prioridade:</strong> <?php echo $chamado['priori_nome']; ?></p>
            <p><strong>Status:</strong> <?php echo $chamado['chamado_status']; ?></p>

                <!-- SE O CHAMADO FOR CANCELADO: -->
                <?php
                if ($chamado['chamado_status'] == 'Cancelado') { ?>
                    <p><strong>Justificativa do cancelamento:</strong> <?php echo $chamado['chamado_cancelamento']; ?></p>
                
                <?php 
                } else { ?>

                    <p><strong>Abertura:</strong> <?php echo $chamado['chamado_abertura']; ?></p>
                    <p><strong>Tempo em aberto:</strong> <?php echo $horas_aberto; ?></p>
                    <p><strong>Tempo total de atendimento:</strong> <?php echo $tempo_atendimento; ?></p>
                    <p><strong>Tempo decorrido até a resolução:</strong> <?php echo $tempo_total_chamado; ?></p>
                    <p><strong>Solução:</strong>

                        <?php
                        if ($chamado['chamado_solucao']) {
                            echo $chamado['chamado_solucao'];

                        } else {
                            echo 'Ainda não finalizado.';
                        }
                        ?>

                <?php } ?>

            </p>

            <!-- BOTÃO PARA RETORNAR À LISTA DE CHAMADOS -->
            <br>
            <a href="lista_chamados.php" class="btn">Voltar para lista</a>
        </div>
    </body>
</html>