<?php
include 'config.php';

$result = $conn->query("SELECT id, senha FROM usuarios");

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $senhaAtual = $row['senha'];

    // Se ainda não estiver criptografada
    if (strlen($senhaAtual) < 60) {
        $novaSenha = password_hash($senhaAtual, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE usuarios SET senha=? WHERE id=?");
        $stmt->bind_param("si", $novaSenha, $id);
        $stmt->execute();
    }
}

echo "Conversão concluída!";
?>