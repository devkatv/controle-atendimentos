<!-- PÁGINA DE CADASTRO DE NOVO SETOR -->


<!-- OPERAÇÕES -->

<?php

# CHAMA O ARQUIVO DE CONEXÃO COM O BANCO DE DADOS
require 'conexao.php';

# VERIFICA SE O FORMULÁRIO FOI ENVIADO PELO MÉTODO POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    # ATRIBUIÇÃO DE VARIÁVEIS COM OS DADOS INSERIDOS NO FORM
    // mesmas nomenclaturas usadas no SQL para manter padronização
    $setor_nome = $_POST['setor_nome']; 
    $setor_descricao = $_POST['setor_descricao'];

    # COMANDO SQL PARA INSERIR NOVO SETOR COM OS DADOS PREENCHIDOS NO FORM
    $sql = "INSERT INTO Setores (
        setor_nome,
        setor_descricao

    ) VALUES (
        '$setor_nome',
        '$setor_descricao'
    )";

    # VERIFICA SE O INSERT FOI FEITO COM SUCESSO
    if (mysqli_query($conexao, $sql)) {
        echo "Novo setor cadastrado com sucesso!";

    # CONDIÇÃO PARA IMPEDIR O CADASTRO SE HOUVER NOME DUPLICADO (melhoria implementada no sql com UNIQUE)
    } elseif (mysqli_errno($conexao) == 1062) {
        echo "Já existe um setor com esse nome.";

    # CONDIÇÃO PARA OUTROS ERROS DE INSERÇÃO NO BANCO
    } else {
        echo "Não foi possível cadastrar um novo setor.";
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

            <h3>Cadastrar novo setor</h3>
            <!-- FORMULÁRIO DE CADASTRO DO NOVO SETOR -->
            <form method="POST">

                <!-- INPUT PARA INFORMAR O NOME DO NOVO SETOR -->
                <label>Nome do novo setor:</label><br>
                <input type="text" name="setor_nome" required><br><br>

                <!-- CAIXA DE TEXTO PARA ADICIONAR DESCRIÇÃO SOBRE O NOVO SETOR -->
                <label>Descrição:</label><br>
                <textarea name="setor_descricao" required></textarea><br><br> 

                <!-- BOTÃO PARA EFETIVAR CADASTRO DO NOVO SETOR -->
                <button type="submit">Cadastrar novo setor</button>

            </form>

            <!-- BOTÃO PARA RETORNAR AO MENU INICIAL -->
            <br>
            <a href="index.php" class="btn">Voltar</a>
        </div>
    </body>
</html>