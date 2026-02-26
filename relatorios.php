<?php
include 'config.php';

$total = $conn->query("SELECT COUNT(*) as total FROM produtos")->fetch_assoc();
$baixo = $conn->query("SELECT COUNT(*) as baixo FROM produtos WHERE quantidade <= nivel_minimo")->fetch_assoc();

echo "<h2>Relatórios</h2>";
echo "Total de Produtos: ".$total['total']."<br>";
echo "Produtos com estoque baixo: ".$baixo['baixo']."<br>";
?>