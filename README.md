# Sistema de Controle de Chamados

Projeto desenvolvido como desafio técnico.

# Contexto:

O sistema foi contextualizado para um ambiente universitário EAD, inspirado em demandas comuns de suporte relacionadas a AVA, mantendo o escopo do desafio, e resultando na definição de setores como Colegiado, Administração e Biblioteca.

O ambiente utilizado foi o Laragon, por ser uma opção adequada ao PHP e com licença gratuita para fins não comerciais.

# Descrição:

Sistema simples para gerenciamento de chamados de suporte internos, permitindo:

- Cadastro de setores e prioridades (com tempo estimado em horas);
- Abertura e cancelamento de chamados;
- Início de atendimento (check-in) com registro de data e hora;
- Finalização de atendimento (check-out) com registro de solução;
- Cálculo do tempo total de atendimento;
- Listagem de chamados;
- Destaque de chamados que ultrapassam o tempo estimado por prioridade.

# Tecnologias utilizadas:

- PHP (procedural);
- MySQL;
- HTML;
- CSS.

# Como executar o projeto:

1. Instalar um ambiente com PHP e MySQL, como Laragon, XAMPP ou similar;
2. Criar/Importar o banco de dados utilizando o arquivo `.sql` incluído no projeto (`controle_atd_db.sql`); 
3. Colocar a pasta do projeto no diretório público do servidor local;
4. Conferir as configurações no arquivo `conexao.php` conforme o ambiente local:
   - servidor: `localhost`
   - usuário do banco de dados
   - senha do banco de dados
   - nome do banco: `controle_atd_db`
5. Iniciar o servidor local e acessar no navegador:
http://localhost/controle-atendimentos/

# Estrutura:

- `/css` -> pasta que guarda os arquivos css;
- `cadastro_chamado.php` -> pg de cadastro de um novo chamado;
- `cadastro_prioridades.php` -> pg de cadastro de uma nova prioridade;
- `cadastro_setor.php` -> pg de cadastro de um novo setor;
- `cancelar.php` -> pg de cancelamento de um chamado;
- `checkin.php` -> pg de configuração do checkin;
- `checkout.php` -> pg do checkout;
- `conexao.php` -> conexão com o banco;
- `index.php` -> menu inicial;
- `lista_chamados.php` -> pg com a lista dos chamados;
- `ver_chamado.php` -> pg de visualização do chamado.

# Dados de teste:

O banco inclui dados iniciais para facilitar a avaliação:

- Setores: Colegiado, Administração e Biblioteca;
- Prioridades: Baixa, Média, Alta e Teste imediato;
- A prioridade "Teste imediato" possui tempo estimado igual a 0 hora para permitir a visualização rápida do destaque de chamados atrasados.
- Foram deixados dois chamados como exemplo. Um finalizado (Teste 1) e um cancelado (Teste 2). 

# Sugestão de teste:

# Sugestão de teste

Após importar o banco de dados e configurar o arquivo `conexao.php`, recomenda-se testar o sistema pelo fluxo abaixo:
1. Acessar a página inicial:
   http://localhost/controle-atendimentos/
2. Cadastrar ou conferir setores e prioridades já existentes.
3. Criar um novo chamado informando:
   - título;
   - descrição;
   - setor;
   - prioridade.
4. Verificar status do chamado recém aberto.
5. Na listagem de chamados, clicar em `Iniciar atendimento` / ou cancelar esse chamado e abrir um novo.
6. Verificar alteração do status do chamado para `Em atendimento`.
7. Clicar em `Finalizar atendimento`.
8. Informar uma breve solução para o chamado.
9. Verificar a alteração do status para `Finalizado` e o tempo total de atendimento.
10. Para testar o destaque de chamados atrasados, utilizar a prioridade com tempo estimado igual a `0` hora. Essa prioridade foi incluída apenas para facilitar a visualização rápida do destaque durante a avaliação.
11. Em qualquer fase (pós-abertura) visualizar os detalhes de um chamado.
