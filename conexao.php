<?php
$localhost = "mysql-314e99ce-evelynkarinne1988-24be.j.aivencloud.com";
$user = "avnadmin";
$senha = "AVNS_iLRaXknNe5HDiuEo75w";
$base = "defaultdb";
$conexao = mysqli_connect($localhost, $user, $senha);
if (!$conexao){
    die("Houve um erro ao conectar a base de dados!" . mysqli_connect_error());
}
$con = mysqli_select_db($conexao, $base) or die(mysqli_error($conexao));
if (!$con){
    die("Houve um erro ao selecionar a base!" . mysqli_error($conexao));
}
mysqli_set_charset($conexao,"utf8");

?>
