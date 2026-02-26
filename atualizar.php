<?php
include 'config.php';

$sql = "UPDATE produtos SET 
nome='$_POST[nome]',
quantidade='$_POST[quantidade]'
WHERE id=$_POST[id]";

$conn->query($sql);

header("Location: listar.php");
?>