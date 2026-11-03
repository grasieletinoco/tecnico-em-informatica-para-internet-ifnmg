<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Meta tags Obrigatórias -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <title>Cadastro</title>
</head>

<body>
    <header></header>

    <main class="container">
        <h1>Cadastro</h1>

        <?php 
        include "conexao.php";

        $nome = $_POST['nome'];
        $endereco = $_POST['endereco'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];
        $data_nascimento = $_POST['data_nascimento'];
        
        $sql = "INSERT INTO `pessoas`(`nome`, `endereco`, `telefone`, `email`, `data_nascimento`) VALUES ('$nome','$endereco','$telefone','$email','$data_nascimento')";

        if (mysqli_query($conexao, $sql)){
            mensagem_cadastro ("success", "$nome - Cadastrado com sucesso!");
        } else {
            mensagem_cadastro ("danger","Erro ao cadastrar!");
        }
        ?>
        <a href="index.php" class="btn btn-primary">Voltar</a>
    </main>

    <footer></footer>

</body>

</html>