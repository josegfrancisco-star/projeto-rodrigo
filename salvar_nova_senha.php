<?php
include 'config.php';

$token = $_POST['token'];
$novaSenha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "UPDATE usuarios 
        SET senha=?, reset_token=NULL, reset_expira=NULL
        WHERE reset_token=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $novaSenha, $token);
$stmt->execute();

echo "Senha redefinida com sucesso!";
echo "<br><a href='login.html'>Voltar ao login</a>";
?>