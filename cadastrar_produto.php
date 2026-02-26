<?php
function cadastrarProduto($conn,$nome,$descricao,$categoria,$preco,$nivel){

    $sql="INSERT INTO produtos(nome,descricao,categoria_id,preco,nivel_minimo)
          VALUES(?,?,?,?,?)";

    $stmt=$conn->prepare($sql);
    $stmt->execute([$nome,$descricao,$categoria,$preco,$nivel]);
}
?>