<?php
include 'config.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "Produto não encontrado.";
    }

    $stmt->close();
}

$conn->close();
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Buscar Produto</title>
    <style>
        input{
    padding: 13px;
    font-size: 13px;
    border-radius: 15px;
    width: 92%;
    }
    .logo{
        width: 50px;
        height: auto;
        position: absolute;
        left: 3%;
        top: 6%;
    }
    h1{
        color: rgb(23, 23, 218);
        position: absolute;
        top: 15%;
        left: 71.3%;
        transform: translate(-50%, -50%);
        width: 50%;
        font-family: 'Montserrat', sans-serif;
        font-size: 50px;  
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
    .buscar{
            margin-left:10px;
            padding: 10px 20px;
            border-radius: 10px;
            position: absolute;
            left: 50%;
            top: 40%;
            transform: translate(-50%, -50%);
    }
    .buscar:hover{
        cursor: pointer;
    }
    .editar {
    display: inline-block;
    padding: 10px;
    background-color: #e6ddf8; 
    color: #4d4d4d;          
    border: 2px solid #a29db1;
    border-radius: 4px;
    text-decoration: none;
    font-family: Arial, sans-serif;
    text-align: center;
    cursor: pointer;
    top: 94%;
    left: 51%;
    transform: translate(-50%, -50%);
    position: absolute;
}

.editar:hover {
    background-color: #d9cffa;
}
    </style>
</head>
<body>

<img class="logo" src="logo.png" alt="Dimension Eletronics">

<button class="voltar" onclick="history.back()">
  ←
   </button>

<h1>ITEM</h1>

<form method="GET">

    
    <input class="id" placeholder="ID" type="number" name="id" required>

    <button class="buscar" type="submit">
        Buscar
    </button>

    <?php if(isset($mensagem)) { ?>
        <p class="mensagem"><?= $mensagem ?></p>
    <?php } ?>

    <input class="nome" placeholder="NOME" type="text" 
    value="<?php if($row) echo $row['nome']; ?>" readonly>

    <input class="quantidade" placeholder="QUANTIDADE" type="text"
    value="<?php if($row) echo $row['quantidade']; ?>" readonly>

    <input class="validade" placeholder="VALIDADE" type="text"
    value="<?php if($row) echo $row['validade']; ?>" readonly>

    <input class="tipo" placeholder="TIPO DO PRODUTO" type="text"
    value="<?php if($row) echo $row['tipo']; ?>" readonly>

    <a href="editar.php?id=<?= $row['id']; ?>" class="editar">EDITAR</a>
</form>


</body>
</html>