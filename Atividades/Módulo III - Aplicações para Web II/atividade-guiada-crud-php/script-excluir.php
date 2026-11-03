<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Meta tags Obrigatórias -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <title>Exclusão</title>
</head>

<body>
    <header></header>

    <main class="container">
        <h1>Exclusão</h1>

        <?php 
        include "conexao.php";
        $cod_pessoa = $_POST['cod_pessoa'];
        $nome = $_POST['nome_pessoa'];
        
        $sql = "DELETE FROM pessoas WHERE cod_pessoa = $cod_pessoa";

        if (mysqli_query($conexao, $sql)){
            mensagem_cadastro ("success", "$nome - Excluído com sucesso!");
        } else {
            mensagem_cadastro ("danger","Erro ao excluir!");
        }
        ?>
        <a href="pesquisar.php" class="btn btn-primary">Voltar</a>
    </main>

    <footer></footer>

</body>

</html>