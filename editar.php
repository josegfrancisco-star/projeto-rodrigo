<?php
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM produtos WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
</body>
</html>

<form action="atualizar.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
Nome: <input type="text" name="nome" value="<?php echo $row['nome']; ?>"><br>
Quantidade: <input type="number" name="quantidade" value="<?php echo $row['quantidade']; ?>"><br>
<button type="submit">Atualizar</button>
</form>