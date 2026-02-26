<?php
include 'conexao.php';

$sql="INSERT INTO produtos(nome,descricao,preco,nivel_minimo)
      VALUES(?,?,?,?)";

$stmt=$conn->prepare($sql);
$stmt->execute([
    $_POST['nome'],
    $_POST['descricao'],
    $_POST['preco'],
    $_POST['nivel']
]);

header("Location: produtos.php");
?>