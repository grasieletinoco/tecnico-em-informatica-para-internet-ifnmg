<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Meta tags Obrigatórias -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <title>Editar</title>
</head>

<body>
    <?php 
    include "conexao.php";
    $id = $_GET['id'];
    $sql = "SELECT * FROM pessoas WHERE cod_pessoa = $id";
    $dados = mysqli_query($conexao, $sql);
    $pessoa = mysqli_fetch_assoc($dados);
    ?>
    <header></header>

    <main class="container">
        <h1>Editar</h1>

        <form action="script-editar.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" class="form-control" id="nome" name="nome" required value="<?php echo $pessoa['nome'];?>">
            </div>
            <div class="form-group">
                <label for="endereco">Endereço</label>
                <input type="text" class="form-control" id="endereco" name="endereco" required value="<?php echo $pessoa['endereco'];?>">
            </div>
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" class="form-control" id="telefone" name="telefone"  required value="<?php echo $pessoa['telefone'];?>">
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" class="form-control" id="email" name="email"  required value="<?php echo $pessoa['email'];?>">
            </div>
            <div class="form-group">
                <label for="data_nascimento">Data de nascimento</label>
                <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required value="<?php echo $pessoa['data_nascimento'];?>">
            </div>
            <input type="hidden" name="cod_pessoa" value="<?php echo $pessoa['cod_pessoa'];?>">
            <button type="submit" class="btn btn-success">Editar</button>
            <a href="index.php" class="btn btn-primary">Voltar para o início</a>
        </form>
    </main>

    <footer></footer>

</body>

</html>