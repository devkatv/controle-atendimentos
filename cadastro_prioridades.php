<!-- PÁGINA DE CADASTRO DE NOVA PRIORIDADE -->


<!-- OPERAÇÕES -->

<?php

# CHAMA O ARQUIVO DE CONEXÃO COM O BANCO DE DADOS
require 'conexao.php';

# VERIFICA SE O FORMULÁRIO FOI ENVIADO PELO MÉTODO POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    # ATRIBUIÇÃO DE VARIÁVEIS COM OS DADOS INSERIDOS NO FORM
    // mesmas nomenclaturas usadas no SQL para manter padronização
    $priori_nome = $_POST['priori_nome']; 
    $priori_tempo_est = $_POST['priori_tempo_est'];

    # COMANDO SQL PARA INSERIR NOVA PRIORIDADE COM OS DADOS PREENCHIDOS NO FORM
    $sql = "INSERT INTO Prioridades (
        priori_nome,
        priori_tempo_est
        
    ) VALUES (
        '$priori_nome',
        '$priori_tempo_est'
    )";

    # VERIFICA SE O INSERT FOI FEITO COM SUCESSO
    if (mysqli_query($conexao, $sql)) {
        echo "Nova prioridade cadastrada com sucesso!";

    # CONDIÇÃO PARA IMPEDIR O CADASTRO SE HOUVER NOME DUPLICADO (melhoria implementada no sql com UNIQUE)
    } elseif (mysqli_errno($conexao) == 1062) {
        echo "Já existe uma prioridade com esse nome.";

    # CONDIÇÃO PARA OUTROS ERROS DE INSERÇÃO NO BANCO
    } else {
        echo "Não foi possível cadastrar uma nova prioridade.";
    }

}

?>


<!-- HTML -->


<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="css/cadastro.css">
    </head>
    <body>
        <div class="box_form">
            <h3>Cadastrar nova prioridade</h3>

            <!-- FORMULÁRIO DE CADATRO DE NOVA PRIORIDADE -->
            <form method="POST">

                <!-- INPUT PARA INFORMAR O NOME DA NOVA PRIORIDADE -->
                <label>Nome do nova prioridade:</label><br>
                <input type="text" name="priori_nome" required><br><br>

                <!-- CAIXA DE TEXTO PARA DEFINIR O TEMPO MÁXIMO ESTIMADO DE ATENDIMENTO NESSA PRIORIDADE -->
                <label>Tempo máximo de atendimento estimado:</label><br>
                <input type="number" name="priori_tempo_est" required><br><br> 

                <!-- BOTÃO PARA EFETIVAR CADASTRO DA NOVA PRIORIDADE -->
                <button type="submit">Cadastrar nova prioridade</button>

            </form>

            <!-- BOTÃO PARA RETORNAR AO MENU INICIAL -->
            <br>
            <a href="index.php" class="btn">Voltar</a>
        </div>
    </body>
</html>