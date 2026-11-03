<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Meta tags Obrigatórias -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <title>Pesquisar</title>
</head>

<body>
    <?php
    include "conexao.php";
    $nome_pesquisado = $_POST['nome_pesquisado'] ?? "";
    $sql = "SELECT * FROM pessoas WHERE nome LIKE '%$nome_pesquisado%'";
    $dados = mysqli_query($conexao, $sql);
    ?>

    <header></header>

    <main class="container">
        <h1>Pesquisar</h1>
        <nav class="navbar navbar-light bg-light">
            <form action="pesquisar.php" method="POST" class="form-inline w-100">
                <input class="form-control w-75 mr-sm-2" type="search" placeholder="Nome" autofocus name="nome_pesquisado">
                <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Pesquisar</button>
            </form>
        </nav>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">Nome completo</th>
                    <th scope="col">Endereço</th>
                    <th scope="col">Telefone</th>
                    <th scope="col">E-mail</th>
                    <th scope="col">Data de nascimento</th>
                    <th scope="col">Funções</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($pessoa = mysqli_fetch_assoc($dados)) {
                    $cod_pessoa = $pessoa['cod_pessoa'];
                    $nome = $pessoa['nome'];
                    $endereco = $pessoa['endereco'];
                    $telefone = $pessoa['telefone'];
                    $email = $pessoa['email'];
                    $data_nascimento = formata_data($pessoa['data_nascimento']);
                    echo <<< TR
                            <tr>
                                <th scope="row">$nome</th>
                                <td>$endereco</td>
                                <td>$telefone</td>
                                <td>$email</td>
                                <td>$data_nascimento</td>
                                <td width = 150px>
                                    <a href="editar.php?id=$cod_pessoa" class="btn btn-warning btn-sm">Editar</a>
                                    <a href="" data-toggle="modal" data-target="#modalExcluir" class="btn btn-danger btn-sm"
                                    onclick="envia_dados($cod_pessoa, '$nome')"
                                    >Excluir</a>
                                </td>
                            </tr>
                        TR;
                }
                ?>
            </tbody>
        </table>

        <a href="index.php" class="btn btn-primary">Voltar para o início</a>
    </main>

    <footer></footer>

    <!-- Modal -->
    <div class="modal fade" id="modalExcluir" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Excluir</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Deseja realmente excluir - <span id="nome"></span>?
                </div>
                <div class="modal-footer">
                    <form action="script-excluir.php" method="POST">
                        <input type="hidden" id="cod_pessoa" name="cod_pessoa">
                        <input type="hidden" id="nome_pessoa" name="nome_pessoa">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function envia_dados(id, nome) {
            document.getElementById('nome').innerText = nome;
            document.getElementById('cod_pessoa').value = id;
            document.getElementById('nome_pessoa').value = nome;
        }
    </script>
    <!-- JavaScript (Opcional) -->
    <!-- jQuery primeiro, depois Popper.js, depois Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>

</body>

</html>