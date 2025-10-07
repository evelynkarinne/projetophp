<?php
include 'conexao.php';

$sql_select = 'SELECT nome,cpf, telefone FROM clientes';
$consulta = mysqli_query($conexao,$sql_select) or die(mysqli_error($conexao));

echo "<h1> MOSTRAR </h1>";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLIENTES CADASTRADOS</title>
</head>
<body>
    <h2>CLIENTES CADASTRADOS</h2>
    <table>
        <tr>
            <th>NOME</th>
            <th>TELEFONE</th>
        </tr>
        <?php
            while ($linha = mysqli_fetch_array($consulta)){
                echo "<tr>";
                echo "<td> $linha[nome] </td>";
                echo "<td> $linha[telefone] </td>";
                echo "<td><a href='deletar.php?cpf=$linha[cpf]'>
                DELETAR </a></td>";
                echo "<td><a href='editar.php'>EDITAR </a></td>";
                echo "</tr>";
            }
        ?>
    </table>
    <br>
    <a href="index.html">VOLTAR</a>
</body>
</html>
