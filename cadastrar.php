<?php
include 'config.php';

$sql = "INSERT INTO produtos 
(codigo,nome,marca,fabricante,validade,tipo,quantidade)
VALUES 
('$_POST[codigo]','$_POST[nome]','$_POST[marca]',
'$_POST[fabricante]','$_POST[validade]',
'$_POST[tipo]','$_POST[quantidade]')";

if ($conn->query($sql)) {
    echo "Produto cadastrado!";
} else {
    echo "Erro!";
}
?>