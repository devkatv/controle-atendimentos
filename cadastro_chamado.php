<!-- PÁGINA DE CADASTRO DE NOVO CHAMADO -->


<!-- OPERAÇÕES -->

<?php  

# CHAMA O ARQUIVO DE CONEXÃO COM O BANCO DE DADOS
require 'conexao.php';

# COMANDOS PARA BUSCAR TODOS OS SETORES E PRIORIDADES CADASTRADOS NO BANCO (e exibi-los no formulário)
$setores = mysqli_query($conexao, 'SELECT * FROM Setores');
$prioridades = mysqli_query($conexao, 'SELECT * FROM Prioridades');

# VERIFICA SE O FORMULÁRIO FOI ENVIADO PELO MÉTODO POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $setor = $_POST['setor'];
    $prioridade = $_POST['prioridade'];

    # COMANDO SQL PARA INSERIR DADOS NAS SEGUINTES COLUNAS DA TABELA 'Chamados'
    /* VALUES informa os valores a serem inseridos
    o status inicial é DEFINIDO como 'Aberto' por padrão
    o chamado_abertura recebe NOW() para registrar o momento exato em que o chamado foi aberto */
    $sql = "INSERT INTO Chamados (
        chamado_titulo,
        chamado_descricao,
        chamado_status, 
        chamado_abertura,
        chamado_setor_id,
        chamado_priori_id

    ) VALUES (
        '$titulo',
        '$descricao',
        'Aberto',
        NOW(),
        '$setor',
        '$prioridade'      
    )";

    # VERIFICA SE O INSERT FOI FEITO COM SUCESSO
    if (mysqli_query($conexao, $sql)) {
        echo "Chamado cadastrado com sucesso!";

    # MENSAGEM QUE RELATA ERRO AO CADASTRAR DO CHAMADO
    } else {
        echo "Erro ao cadastrar chamado.";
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
            <h3>Cadastrar novo chamado</h3> 

            <!-- FORMULÁRIO DE CADASTRO DO CHAMADO -->
            <form method="POST">

                <!-- INPUT PARA INFORMAR O TÍTULO DO CHAMADO -->
                <label>Título:</label><br>
                <input type="text" name="titulo" required><br><br> <!-- 'REQUIRED' TORNA O CAMPO OBRIGATÓRIO -->

                <!-- CAIXA DE TEXTO PARA DESCREVER O CHAMADO QUE ESTÁ SENDO CADASTRADO -->
                <label>Descrição:</label><br>
                <textarea name="descricao" required></textarea><br><br>

                <!-- DROPDOWN PARA SELECIONAR O 'SETOR' DEMANDANTE DO CHAMADO -->
                <label>Setor:</label><br>
                <select name="setor" required>
                    <option value="" disabled selected>Selecione</option>

                    <!-- A FUNÇÃO RETORNA OS 'SETORES' QUE ESTÃO NO BANCO -->
                    <?php while ($setor = mysqli_fetch_assoc($setores)) { ?> 

                        <!-- O ID NÃO APARECE PARA O USUÁRIO, MAS É LIDO PELO SISTEMA -->
                        <option value="<?php echo $setor['setor_id']; ?>"> 

                            <!-- MOSTRA OS NOMES NA TELA-->
                            <?php echo $setor['setor_nome']; ?>
                        </option>
                    <?php } ?>
                </select><br><br>

                <!-- DROPDOWN PARA SELECIONAR A CLASSIFICAÇÃO DA 'PRIORIDADE' DO CHAMADO -->
                <label>Prioridade:</label><br>
                <select name="prioridade" required>
                    <option value="" disabled selected>Selecione</option>
                    <?php while ($prioridade = mysqli_fetch_assoc($prioridades)) { ?>
                        <option value="<?php echo $prioridade['priori_id'];?>">
                            <?php echo $prioridade['priori_nome']; ?>
                        </option>
                    <?php } ?>
                </select><br><br>

                <!-- BOTÃO PARA EFETIVAR O CADASTRO -->
                <button type="submit">Cadastrar</button>
            </form>

            <!-- BOTÃO PARA RETORNAR AO MENU INICIAL -->
            <br>
            <a href="index.php" class="btn">Voltar</a>
        </div>
    </body>
</html>