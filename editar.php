<?php
include 'config.php';

if (!isset($_GET['id'])) {
    die("ID não informado.");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Produto não encontrado.");
}

$row = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Produto</title>

<style>
    h1{
        color: rgb(23, 23, 218);
        position: absolute;
        top: 15%;
        left: 62%;
        transform: translate(-50%, -50%);
        width: 50%;
        font-family: 'Montserrat', sans-serif;
        font-size: 50px;  
    }
    span{
        color: rgb(255, 90, 0);
    }
    .logo{
        width: 50px;
        height: auto;
        position: absolute;
        left: 3%;
        top: 6%;
    }.voltar{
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
     input{
    padding: 13px;
    font-size: 13px;
    border-radius: 15px;
    width: 92%;
    }
    .id{
        position: absolute;
        top: 40%;
        left: 36%;
        transform: translate(-50%, -50%);
        width: 20%;
        text-decoration: none;
        font-size: 18px;
    }
        .nome{
        position: absolute;
        top: 55%;
        left: 51%;
        transform: translate(-50%, -50%);
        width: 50%;
        text-decoration: none;
        font-size: 18px;
    }
    .validade{
        position: absolute;
        top: 65%;
        left: 51%;
        transform: translate(-50%, -50%);
        width: 50%;
        text-decoration: none;
        font-size: 18px;
    }
    .tipo{
        position: absolute;
        top: 75%;
        left: 51%;
        transform: translate(-50%, -50%);
        width: 50%;
        text-decoration: none;
        font-size: 18px;
    }
    .quantidade{
        position: absolute;
        top: 85%;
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
    top: 94%;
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
.btn.excluir {
    background: white;
    color: #333;
    border: 3px solid #ff3860;
    border-radius: 0 50px 50px 0;
}
.btn.excluir:hover {
    background: #ffe5e9;
}
.btn-group {
    border-radius: 50px;
}
.nomeicon{
    position: absolute;
    top: 55%;
    left: 79%;
    transform: translate(-50%, -50%);
    width: 35px;
}
.validadeicon{
    position: absolute;
    top: 65%;
    left: 79%;
    transform: translate(-50%, -50%);
    width: 35px;
}
.tipoicon{
    position: absolute;
    top: 75%;
    left: 79%;
    transform: translate(-50%, -50%);
    width: 35px;
}
.quantidadeicon{
    position: absolute;
    top: 85%;
    left: 79%;
    transform: translate(-50%, -50%);
    width: 35px;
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

<h1>EDITAR <span> PRODUTO</span></h1>

<form action="processar.php" method="POST">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

    <input class="id" type="text"
    value="<?php if($row) echo $row['id']; ?>" readonly>

    <input class="nome" type="text" name="nome" value="<?= $row['nome']; ?>" required>
<img src="edit.png" alt="Edit" class="nomeicon">

    <input class="quantidade"type="number" name="quantidade" value="<?= $row['quantidade']; ?>" required>
<img src="edit.png" alt="Edit" class="quantidadeicon">

    <input class="validade" type="date" name="validade" value="<?= $row['validade']; ?>" required>
<img src="edit.png" alt="Edit" class="validadeicon">

    <input class="tipo" type="text" name="tipo" value="<?= $row['tipo']; ?>" required>
<img src="edit.png" alt="Edit" class="tipoicon">

    <div class="btn-group">
    <button type="submit" name="acao" value="atualizar" class="btn salvar">
        ✔ SALVAR
    </button>

    <button type="submit" name="acao" value="excluir" class="btn excluir">
        EXCLUIR
    </button>
</div>
</form>

</body>
</html>