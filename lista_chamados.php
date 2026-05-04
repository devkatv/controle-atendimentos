<!-- PÁGINA DE LISTAGEM DOS CHAMADOS -->


<!-- OPERAÇÕES -->

<?php

# CONEXÃO COM O BANCO DE DADOS
# (dentro de conexao.php foi estabelecida a variável $conexao, então não há necessidade de recrrá-la aqui)
require 'conexao.php'; 

# DEFINIÇÃO DO FUSO HORÁRIO (foi necessário adicionar pois o sistema estava calculando com 3h à frente)
date_default_timezone_set('America/Sao_Paulo');

# SCRIPT DA CONSULTA DOS CHAMADOS COM RETORNO DA PRIORIDADE E DO SETOR VINCULADOS A ELES (feito pelo JOIN)
# (graças ao INNER JOIN, basta fazer um SELECT ao invés de 3) 
$sql = "
    SELECT
        Chamados.chamado_id,
        Chamados.chamado_titulo,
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
    ORDER BY
    CASE
        WHEN Chamados.chamado_status = 'Aberto' THEN 1
        WHEN Chamados.chamado_status = 'Em atendimento' THEN 2
        WHEN Chamados.chamado_status = 'Finalizado' THEN 3
        WHEN Chamados.chamado_status = 'Cancelado' THEN 4
    END,
    Chamados.chamado_abertura DESC
";

# EXECUÇÃO DA CONSULTA
# (o QUERY envia o comando em $sql através de $conexao)
$resultado = mysqli_query($conexao, $sql); 


# VERIFICAÇÃO DO SUCESSO DA CONSULTA
if (!$resultado) { // que também poderia ser ($resultado == false)
    die('Não foi possível listar os chamados: ' . mysqli_error($conexao)); 
}

?>


<!-- HTML -->

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="css/lista_chamados.css">
    </head>
    <body>
        <div class="box_form">
            
            <h3>Lista de Chamados</h3>

            <!-- ESTRUTURA DA TABELA (definição das colunas) -->
            <table>

                <tr>
                    <th>ID</th>
                    <th>Título</h>
                    <th>Setor</h>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Ações</th>
                    <th>Tempo total de atendimento</th>
                </tr>

                <?php while($chamado = mysqli_fetch_assoc($resultado)) { ?>

                    <!-- LÓGICA PARA DETECÇÃO DE CHAMADOS EM ATRASO -->

                    <!-- o tempo estimado da prioridade foi entendido como o prazo para resolução do chamado, então a contagem desse prazo se inicia com 
                    a abertura do chamado e segue até que o registro do checkout; mesmo que não haja o checkout, o chamado pode ganhar destaque de "atraso"
                    caso tempo decorrido desde sua abertura ultrapasse o tempo estimado definido pela prioridade -->
                    <?php

                    # DEFINE VARIÁVEL PARA IDENTIFICAR CHAMADOS QUE ULTRAPASSARAM O TEMPO ESTIMADO CONFORME PRIORIDADE VINCULADA
                    $atrasado = false;

                    # CONDIÇÃO QUE VERIFICA SE O CHAMADO POSSUI ABERTURA REGISTRADA NO BANCO
                    if ($chamado['chamado_abertura']) {
                        
                        # TRANSFORMA O VALOR CONTIDO EM chamado_abertura EM UM OBJETO DE DATA PARA FINS DE CÁLCULO
                        $abertura = new DateTime($chamado['chamado_abertura']);
                        
                        # CONDIÇÃO QUE VERIFICA SE O CHAMADO POSSUI CHECKOUT REGISTRADO NO BANCO
                        if ($chamado['chamado_checkout']) {
                            $fim = new DateTime($chamado['chamado_checkout']);     
                            
                        # CASO NÃO TENHA OCORRIDO CHECKOUT AINDA, O SISTEMA USA O HORÁRIO ATUAL PARA VERIFICAR SE O PRAZO JÁ FOI ULTRAPASSADO
                        } else {
                            $fim = new DateTime();
                        }

                        # CÁLCULO DO INTERVALO ENTRE ABERTURA DO CHAMADO E CHECKOUT (OU HORÁRIO ATUAL) PARA VERIFICAÇÃO DE ATRASO
                        $interv_abertura = $abertura->diff($fim);

                        # CONVERTE O INTERVALO TOTAL DECORRIDO DESDE A ABERTURA DO CHAMADO, PARA HORAS
                        $horas_total = 
                            ($interv_abertura->days * 24) + ($interv_abertura->h) + $interv_abertura->i / 60;

                        # DEFINE O LIMITE DE TEMPO (H) CONFORME A PRIORIDADE
                        $limite_horas = $chamado['priori_tempo_est'];

                        # CONDIÇÃO COMPARATIVA QUE DEFINE SE HÁ ATRASO (TEMPO DESDE A ABERTURA > TEMPO ESTIMADO)
                        if ($horas_total > $limite_horas) {
                            $atrasado = true;
                        }
                    }

                    ?>

                    <!-- HTML -->
                    <tr 
                        <?php 

                        # CONDIÇÃO QUE APLICA COR NA LINHA DO CHAMADO CONFORME SUA SITUAÇÃO EM RELAÇÃO AO TEMPO ESTIMADO DE CADA PRIORIDADE
                        if ($atrasado) {
                            echo "style='background-color: #ff7984ff;'"; 
                        } else {
                            echo "style='background-color: rgb(233, 233, 233);'";
                        }
                        ?>
                    >

                        <!-- EXIBE AS AÇÕES DISPONÍVEIS CONFORME O STATUS DO CHAMADO -->
                        <td><?php echo $chamado['chamado_id'];?></td>
                        <td><?php echo $chamado['chamado_titulo'];?></td>
                        <td><?php echo $chamado['setor_nome'];?></td>
                        <td><?php echo $chamado['priori_nome'];?></td>
                        <td><?php echo $chamado['chamado_status'];?></td>

                        <td>

                            <a class="btn" href="ver_chamado.php?id=<?php echo $chamado['chamado_id']; ?>">
                                Visualizar<br>
                            </a>

                            <!-- CONDIÇÃO QUE PERMITE NOVAS AÇÕES MEDIANTE O STATUS ATUAL DO CHAMADO -->
                            <?php if ($chamado['chamado_status'] == 'Aberto') { ?>
                                <a class="btn" href="checkin.php?id=<?php echo $chamado['chamado_id']; ?>">
                                    Iniciar
                                </a>
                                <a class="btn" href="cancelar.php?id=<?php echo $chamado['chamado_id']; ?>">
                                    Cancelar
                                </a>
                            <?php } elseif ($chamado['chamado_status'] == 'Em atendimento') { ?>
                                <a class="btn" href="checkout.php?id=<?php echo $chamado['chamado_id']; ?>">
                                    Finalizar
                                </a>
                            <?php } ?>
                        </td>

                        <td>
                            <?php 

                            # CÁLCULO PARA EXIBIR O TEMPO TOTAL DE ATENDIMENTO (DO CHECKIN AO CHECKOUT)
                            if ($chamado['chamado_checkin'] && $chamado['chamado_checkout']) {
                                    $inicio_atend = new DateTime($chamado['chamado_checkin']);
                                    $fim_atend = new DateTime($chamado['chamado_checkout']);
                                    $tempo_atend = $inicio_atend->diff($fim_atend);
                                    echo $tempo_atend->h . 'h ' . $tempo_atend->i . 'min.';

                            # CASO O ATENDIMENTO AINDA NÃO TENHA SIDO FINALIZADO, CALCULA O TEMPO DE ATENDIMENTO ATÉ O HORÁRIO ATUAL
                            } elseif ($chamado['chamado_checkin']) {
                                $inicio_atend = new DateTime($chamado['chamado_checkin']);
                                $agora = new DateTime();
                                $tempo_atend = $inicio_atend->diff($agora);
                                echo $tempo_atend->h . 'h ' . $tempo_atend->i . 'min, em andamento.';

                            } else {
                                echo 'Não iniciado.';
                            }

                            ?>
                        </td>

                    </tr>   

                <?php } ?>

            </table>

            <!-- BOTÃO PARA RETORNAR AO MENU INICIAL -->
            <br>
            <a href="index.php" class="btn">Voltar</a>
        </div>
    </body>
</html>