<?php
function movimentar($conn,$produto,$usuario,$tipo,$qtd,$obs){

    $sql="INSERT INTO movimentacoes
          (produto_id,usuario_id,tipo,quantidade,observacao)
          VALUES(?,?,?,?,?)";

    $stmt=$conn->prepare($sql);
    $stmt->execute([$produto,$usuario,$tipo,$qtd,$obs]);
}
?>