<?php
include 'conexao.php';

$sql="INSERT INTO movimentacoes
      (produto_id,usuario_id,tipo,quantidade,observacao)
      VALUES(?,?,?,?,?)";

$stmt=$conn->prepare($sql);
$stmt->execute([
    $_POST['produto'],
    1, 
    $_POST['tipo'],
    $_POST['quantidade'],
    $_POST['obs']
]);

header("Location: movimentar.php");
?>