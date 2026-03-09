<?php
include 'config.php';

if (!isset($_POST['acao'])) {
    die("Ação não informada.");
}

$acao = $_POST['acao'];
$id = intval($_POST['id']);

if ($acao === "atualizar") {

    if (
        !isset($_POST['nome']) ||
        !isset($_POST['quantidade']) ||
        !isset($_POST['validade']) ||
        !isset($_POST['tipo'])
    ) {
        die("Dados incompletos.");
    }

    $nome = $_POST['nome'];
    $quantidade = $_POST['quantidade'];
    $validade = $_POST['validade'];
    $tipo = $_POST['tipo'];

    $stmt = $conn->prepare("
        UPDATE produtos 
        SET nome=?, quantidade=?, validade=?, tipo=?
        WHERE id=?
    ");

    $stmt->bind_param("sissi", $nome, $quantidade, $validade, $tipo, $id);
    $stmt->execute();

    echo "Produto atualizado com sucesso!";

} elseif ($acao === "excluir") {

    $stmt = $conn->prepare("DELETE FROM produtos WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo "Produto excluído com sucesso!";

} else {
    echo "Ação inválida.";
}

$stmt->close();
$conn->close();
?>