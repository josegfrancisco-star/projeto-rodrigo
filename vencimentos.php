<?php
$conn = new mysqli("localhost", "root", "", "controle_estoque");

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$hoje = date("Y-m-d");

// =========================
// PRODUTOS POR VENCIMENTO
// =========================
$sql = "SELECT nome, quantidade, validade, total_vendido 
        FROM produtos 
        WHERE validade IS NOT NULL
        ORDER BY validade ASC";

$result = $conn->query($sql);

// =========================
// PRODUTO MAIS VENDIDO
// =========================
$mais_vendido_sql = "SELECT nome, total_vendido 
                     FROM produtos 
                     ORDER BY total_vendido DESC 
                     LIMIT 1";

$mais_vendido = $conn->query($mais_vendido_sql)->fetch_assoc();

// =========================
// PRODUTO MENOS VENDIDO
// =========================
$menos_vendido_sql = "SELECT nome, total_vendido 
                      FROM produtos 
                      ORDER BY total_vendido ASC 
                      LIMIT 1";

$menos_vendido = $conn->query($menos_vendido_sql)->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Relatório Completo</title>

<style>
body {
    font-family: Arial;
    background: #f4f4f4;
    padding: 40px;
}

.container {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th {
    background: black;
    color: white;
}

.vencido {
    background: #ffcccc;
}

.proximo {
    background: #fff3cd;
}

.top-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.card {
    background: #eee;
    padding: 15px;
    border-radius: 8px;
    width: 48%;
}
</style>

</head>
<body>

<div class="container">

<h2>📊 Relatório Geral do Estoque</h2>

<div class="top-info">

<div class="card">
<h3>🏆 Produto Mais Vendido</h3>
<p><strong><?php echo $mais_vendido['nome'] ?? 'N/A'; ?></strong></p>
<p>Total Vendido: <?php echo $mais_vendido['total_vendido'] ?? 0; ?></p>
</div>

<div class="card">
<h3>📉 Produto Menos Vendido</h3>
<p><strong><?php echo $menos_vendido['nome'] ?? 'N/A'; ?></strong></p>
<p>Total Vendido: <?php echo $menos_vendido['total_vendido'] ?? 0; ?></p>
</div>

</div>

<h3>📅 Produtos por Ordem de Vencimento</h3>

<table>
<tr>
<th>Produto</th>
<th>Quantidade</th>
<th>Validade</th>
<th>Total Vendido</th>
<th>Status</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {

        $validade = $row['validade'];
        $status = "";
        $classe = "";

        if ($validade < $hoje) {
            $status = "🔴 Vencido";
            $classe = "vencido";
        } 
        elseif ($validade <= date('Y-m-d', strtotime('+30 days'))) {
            $status = "🟡 Próximo";
            $classe = "proximo";
        } 
        else {
            $status = "🟢 Normal";
        }

        echo "<tr class='$classe'>
                <td>{$row['nome']}</td>
                <td>{$row['quantidade']}</td>
                <td>{$row['validade']}</td>
                <td>{$row['total_vendido']}</td>
                <td>$status</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>Nenhum produto encontrado</td></tr>";
}
?>

</table>

</div>

</body>
</html>

<?php
$conn->close();
?>