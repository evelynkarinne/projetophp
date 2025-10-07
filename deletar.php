<?php 
include 'conexao.php';
$id = $_GET["cpf"];
$sql = "DELETE FROM clientes WHERE cpf='$id'";
//Executar a inserção
$consulta = mysqli_query($conexao, $sql) or die(mysqli_error($conexao));
if ($consulta){
		echo "<script> alert('Dado excluído com sucesso!');
	        window.location.href='exibir.php';</script>";
	}else{
		echo "<script> alert('Aconteceu um erro!');
	    window.location.href='exibir.php';</script>";
	}
?>