<?php
include 'config.php';

$token = $_GET['token'];

$sql = "SELECT * FROM usuarios 
        WHERE reset_token=? 
        AND reset_expira > NOW()";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
?>

<form action="salvar_nova_senha.php" method="POST">
    <input type="hidden" name="token" value="<?php echo $token; ?>">
    Nova senha:<br>
    <input type="password" name="senha" required><br>
    <button type="submit">Salvar nova senha</button>
</form>

<?php
} else {
    echo "Token inválido ou expirado.";
}
?>