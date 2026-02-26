<?php
include 'config.php';

$result = $conn->query("SELECT * FROM produtos");

echo "<h2>Produtos</h2>";

while($row = $result->fetch_assoc()) {
    echo "Código: ".$row['codigo']." | ";
    echo "Nome: ".$row['nome']." | ";
    echo "Qtd: ".$row['quantidade']." | ";
    echo "<a href='editar.php?id=".$row['id']."'>Editar</a> | ";
    echo "<a href='excluir.php?id=".$row['id']."'>Excluir</a><br>";
}
?>