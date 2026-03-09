<?php
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $conn = new mysqli("localhost", "root", "", "controle_estoque");

    if ($conn->connect_error) {
        die("Erro na conexão: " . $conn->connect_error);
    }

    $produto = $_POST['produto'];

    $stmt = $conn->prepare("SELECT nome, quantidade, nivel_minimo, nivel_maximo 
                            FROM produtos WHERE id = ?");
    $stmt->bind_param("s", $produto);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $dados = $resultado->fetch_assoc();

        $quantidade = $dados['quantidade'];
        $min = $dados['nivel_minimo'];
        $max = $dados['nivel_maximo'];

        if ($quantidade <= $min) {
            $mensagem = "🔴 Estoque MÍNIMO (Crítico): " . $quantidade;
        } 
        elseif ($quantidade >= $max) {
            $mensagem = "🟢 Estoque MÁXIMO: " . $quantidade;
        } 
        else {
            $mensagem = "🟡 Estoque MEDIANO: " . $quantidade;
        }

    } else {
        $mensagem = "Produto não encontrado.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatório de Nível de Estoque</title>

<style>
h1{
        color: rgb(23, 23, 218);
        position: absolute;
        top: 23%;
        left: 60%;
        transform: translate(-50%, -50%);
        width: 50%;
        font-family: 'Montserrat', sans-serif;
        font-size: 50px;  
    }
    span{
        color: rgb(255, 90, 0);
    }

.container {
    background: white;
    width: 400px;
    margin: auto;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
}

input{
    padding: 13px;
    font-size: 13px;
    border-radius: 15px;
    width: 50%;
    position: absolute;
    top: 45%;
    left:50%;
    transform: translate(-50%, -50%);
}
.verificar {
    padding: 8px 20px;
    background: black;
    color: white;
    border: none;
    cursor: pointer;
    position: absolute;
    top: 55%;
    left:50%;
    transform: translate(-50%, -50%);
}

.resultado{
    margin-top: 20px;
    font-size: 18px;
    font-weight: bold;
    position: absolute;
    top: 75%;
    left: 50%;
    transform: translate(-50%, -50%);
    border;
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
</style>

</head>
<body>

<a href="dashboard.php">
<img class="logo" src="logo.png" alt="Dimension Eletronics">
</a>

<button class="voltar" onclick="history.back()">
    ←
</button>

    <h1>NÍVEL DE <span> ESTOQUE</span></h1>

    <form method="POST">
        <input type="text" name="produto" placeholder="DIGITE O ID DO PRODUTO" required>
        <br>
        <button class="verificar" type="submit">Verificar</button>
    </form>

    <?php if($mensagem != "") { ?>
        <div class="resultado">
            <?php echo $mensagem; ?>
        </div>
    <?php } ?>


</body>
</html>