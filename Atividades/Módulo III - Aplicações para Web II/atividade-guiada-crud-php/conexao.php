<?php 
$hostname = "localhost";
$username = "root";
$password = "";
$database = "crud_pessoas";

if ($conexao = mysqli_connect($hostname, $username, $password, $database)){
    // echo "Conexão realizada com sucesso!";
} else {
    echo "Erro na conexão!";
}

function mensagem_cadastro($tipo, $mensagem){
    echo <<< MSG
        <div class="alert alert-$tipo" role="alert">
        $mensagem
        </div>
        MSG;
}

function formata_data($data){ 
    $partes_data = explode('-',$data);
    $data_formatada = $partes_data[2] . '/' . $partes_data[1] . '/' . $partes_data[0];
    return $data_formatada;
}

?>