<!DOCTYPE html>
<html>
<head>
<title>Cadastrar</title>
<style>
    .logo{
        width: 50px;
        height: auto;
        position: absolute;
        left: 3%;
        top: 6%;
    }
    .voltar{
        position: fixed;
        right: 3%;
        background: transparent;
        border: none;
        font-size: 20px;
        top: 39px;
    }
    .voltar:hover{
        cursor: pointer;
    }
    h1{
        color: rgb(23, 23, 218);
        position: absolute;
        top: 23%;
        left: 62%;
        transform: translate(-50%, -50%);
        width: 50%;
        font-family: 'Montserrat', sans-serif;
        font-size: 50px;  
    }
    span{
        color: rgb(255, 90, 0);
    }
    .nome{
        position: absolute;
        top: 42%;
        left: 51%;
        transform: translate(-50%, -50%);
        width: 50%;
        text-decoration: none;
        font-size: 18px;
    }
    .validade{
        position: absolute;
        top: 52%;
        left: 51%;
        transform: translate(-50%, -50%);
        width: 50%;
        text-decoration: none;
        font-size: 18px;
    }
    .tipo{
        position: absolute;
        top: 62%;
        left: 51%;
        transform: translate(-50%, -50%);
        width: 50%;
        text-decoration: none;
        font-size: 18px;
    }
    .quantidade{
        position: absolute;
        top: 72%;
        left: 51%;
        transform: translate(-50%, -50%);
        width: 50%;
        text-decoration: none;
        font-size: 18px;
    }
.btn-group {
    display: inline-flex;
    border-radius: 50px;
    overflow: hidden;         
    border: 2px solid #ccc;    
    position: absolute;
    top: 93%;
    left: 51%;
    transform: translate(-50%, -50%);
}
.btn-group .btn {
    padding: 8px 20px;
    font-size: 14px;
    border: none;
    cursor: pointer;
    background: transparent;
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
}
.btn.salvar {
    background: #eee4ff;      
    color: #333;
    border-right: 2px solid #ccc;
}
.btn.salvar:hover {
    background: #d8caff;
}
.btn.salvar {
    border: 3px solid #48c774;
    border-radius: 50px 0 0 50px;
}
.btn.descartar {
    background: white;
    color: #333;
    border: 3px solid #ff3860;
    border-radius: 0 50px 50px 0;
}
.btn.descartar:hover {
    background: #ffe5e9;
}
.btn-group {
    border-radius: 50px;
}
input{
    padding: 13px;
    font-size: 13px;
    border-radius: 15px;
    width: 92%;
}
</style>
</head>
<body>

<a href="dashboard.php">
<img class="logo" src="logo.png" alt="Dimension Eletronics">
</a>

<button class="voltar" onclick="history.back()">
  ←
   </button>


<h1>CADASTRAR <span> ITEM</span></h1>

<form action="cadastrar.php" method="POST">
    <input class="nome" placeholder="NOME" type="text" name="nome"><br>
    <input class="validade" type="text" name="data" placeholder="VALIDADE" onfocus="this.type='date'" onblur="if(!this.value) this.type='text'"><br>
    <input class="tipo" placeholder="TIPO DE PRODUTO" type="text" name="tipo"><br>
    <input class="quantidade" placeholder="QUANTIDADE" type="number" name="quantidade"><br>

    <div class="btn-group">
    <button class="btn salvar" type="submit">✓ Salvar</button>
    <button class="btn descartar" type="reset">Descartar</button>
    </div>

</form>


</body>
</html>