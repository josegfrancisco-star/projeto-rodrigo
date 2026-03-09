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
<style>
    .logo{
        width: 50px;
        height: auto;
        position: absolute;
        left: 3%;
        top: 6%;
    }
    div{
        position: fixed;
        right: 3%;
        background-color: red;
        border: none;
        font-size: 20px;
        padding: 10px;
        border-radius: 20px;
        top: 6%;
        width: 40px;
    }
    .Cadastrar{
        position: absolute;
        top: 45%;
        left: 35%;
        transform: translate(-50%, -50%);
        width: 30%;
        text-decoration: none;
        color: black;
        font-size: 30px;
    }
    .Cadastraricon{
        position: absolute;
        top: 45%;
        left: 19%;
        transform: translate(-50%, -50%);
        background: transparent;
        border: none;
        font-size: 25px;
    }
    .Estoque{
        position: absolute;
        top: 55%;
        left: 35%;
        transform: translate(-50%, -50%);
        width: 30%;
        text-decoration: none;
        color: black;
        font-size: 30px;
    }
    .Estoqueicon{
        width: 25px;
        height: auto;
        position: absolute;
        left: 18.1%;
        top: 53.6%;
    }
    .Nivel{
        position: absolute;
        top: 65%;
        left: 35%;
        transform: translate(-50%, -50%);
        width: 30%;
        text-decoration: none;
        color: black;
        font-size: 30px;
    }
    .Nivelicon{
        width: 45px;
        height: auto;
        position: absolute;
        left: 17.5%;
        top: 62%;
    }
    .Relatorios{
        position: absolute;
        top: 75%;
        left: 35%;
        transform: translate(-50%, -50%);
        width: 30%;
        text-decoration: none;
        color: black;
        font-size: 30px;
    }
    .Relatoriosicon{
        width: 25px;
        height: auto;
        position: absolute;
        left: 18%;
        top: 73.7%;
    }
    .Avisos{
        position: absolute;
        top: 85%;
        left: 35%;
        transform: translate(-50%, -50%);
        width: 30%;
        text-decoration: none;
        color: black;
        font-size: 30px;
    }
    .Avisosicon{
        width: 25px;
        height: auto;
        position: absolute;
        left: 18.1%;
        top: 83.6%;
    }
    .Sair{
        text-decoration: none;
        color: White;
    }
    .h1{
        color: rgb(23, 23, 218);
        position: absolute;
        top: 20%;
        left: 56%;
        transform: translate(-50%, -50%);
        width: 30%;
        font-family: Arial, sans-serif;
        font-size: 50px;
    }
    .span{
        color: rgb(255, 90, 0);
        position: absolute;
        top: 26%;
        left: 60%;
        transform: translate(-50%, -50%);
        width: 30%;
        font-family: Arial, sans-serif;
        font-size: 50px;
    }
    button{
        background: transparent;
        border: none;
    }
    button:hover{
        cursor: pointer;
    }
</style>

</head>
<body>

<img class="logo" src="logo.png" alt="Dimension Eletronics">



<h1 class="h1">CONTROLE DE</h1><br>
<h1 class="span">ESTOQUE</h1>

<button class="Cadastraricon" onclick="window.location.href='cadastrar.html'">
    ✚
</button>
<a class="Cadastrar" href="cadastro.php">CADASTRAR ITEM</a><br>

<button onclick="window.location.href='listar.php'">
    <img class="Estoqueicon" src="inbox.png" alt="">
</button>
<a class="Estoque" href="listar.php">PRODUTOS EM ESTOQUE</a><br>

<button onclick="window.location.href='relatorio_nivel.php'">
    <img class="Nivelicon" src="folder.png" alt="">
</button>
<a class="Nivel" href="relatorio_nivel.php">NÍVEL DE ESTOQUE</a><br>

<button onclick="window.location.href='vencimentos.php'">
    <img class="Relatoriosicon" src="relatorio.jpeg" alt="">
</button>
<a class="Relatorios" href="vencimentos.php">RELATÓRIOS</a><br>

<button onclick="window.location.href='relatorios.php'">
    <img class="Avisosicon" src="notification.png" alt="">
</button>
<a class="Avisos" href="relatorios.php">AVISOS E NOTIFICAÇÕES</a><br>

<div>
<a class="Sair" href="logout.php">Sair</a>
</div>

<script>
function ir(pagina){
    window.location.href=pagina;
}
</script>

</body>
</html>