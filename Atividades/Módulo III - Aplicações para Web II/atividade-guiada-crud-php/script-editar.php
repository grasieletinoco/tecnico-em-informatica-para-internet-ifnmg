<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Meta tags Obrigatórias -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <title>Edição</title>
</head>

<body>
    <header></header>

    <main class="container">
        <h1>Edição</h1>

        <?php 
        include "conexao.php";
        $cod_pessoa = $_POST['cod_pessoa'];
        $nome = $_POST['nome'];
        $endereco = $_POST['endereco'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];
        $data_nascimento = $_POST['data_nascimento'];
        
        $sql = "UPDATE `pessoas` SET `nome`='$nome',`endereco`='$endereco',`telefone`='$telefone',`email`='$email',`data_nascimento`='$data_nascimento' WHERE cod_pessoa = $cod_pessoa";

        if (mysqli_query($conexao, $sql)){
            mensagem_cadastro ("success", "$nome - Editado com sucesso!");
        } else {
            mensagem_cadastro ("danger","Erro ao editar!");
        }
        ?>
        <a href="pesquisar.php" class="btn btn-primary">Voltar</a>
    </main>

    <footer></footer>

</body>

</html>