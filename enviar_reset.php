<?php
include 'config.php';

$email = $_POST['email'];

$sql = "SELECT * FROM usuarios WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $token = bin2hex(random_bytes(32));
    $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

    $update = $conn->prepare("UPDATE usuarios SET reset_token=?, reset_expira=? WHERE email=?");
    $update->bind_param("sss", $token, $expira, $email);
    $update->execute();

    echo "Link de redefinição:<br>";
    echo "<a href='resetar_senha.php?token=$token'>Clique aqui para redefinir</a>";

} else {
    echo "Email não encontrado.";
}
?>