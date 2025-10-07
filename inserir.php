<?php
    include "conexao.php";
//$variável e depois = é o atributo name do html
    $nome = $_POST["nome"];
    $cpf = $_POST["cpf"];
    $telefone = $_POST["tel"];
    $end = $_POST["endereco"];
    $cep = $_POST["cep"];

    $sql = "INSERT INTO clientes VALUES ('$nome','$cpf','$telefone','$end','$cep')";
    $teste = mysqli_query($conexao, $sql) or die(mysqli_error($conexao));
    if ($teste){
        echo '<script> alert("Dados inseridos");
        window.location.href="index.html";</script>';
    }else{
        echo '<script> alert("Algo de errado não está certo");
        window.location.href="index.html";</script>';
    }
?>