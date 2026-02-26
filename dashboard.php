<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.html");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Controle</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>CONTROLE DE <span>ESTOQUE</span></h1>

<h2>Controle de Estoque</h2>

<a href="cadastrar.html">Cadastrar Produto</a><br>
<a href="listar.php">Produtos em Estoque</a><br>
<a href="relatorios.php">Relatórios</a><br>
<a href="logout.php">Sair</a>
</div>

<script>
function ir(pagina){
    window.location.href=pagina;
}
</script>

</body>
</html>