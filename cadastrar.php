<?php 
include 'config.php';

if (
    isset($_POST['nome'], $_POST['data'], $_POST['tipo'], $_POST['quantidade']) &&
    !empty($_POST['nome']) &&
    !empty($_POST['data']) &&
    !empty($_POST['tipo']) &&
    !empty($_POST['quantidade'])
) {

    $nome = $conn->real_escape_string($_POST['nome']);
    $data = $conn->real_escape_string($_POST['data']);
    $tipo = $conn->real_escape_string($_POST['tipo']);
    $quantidade = $conn->real_escape_string($_POST['quantidade']);

    $sql = "INSERT INTO produtos (nome, validade, tipo, quantidade) 
            VALUES ('$nome', '$data', '$tipo', '$quantidade')";

    if ($conn->query($sql)) {
        echo "Produto cadastrado!";
    } else {
        echo "Erro ao cadastrar!";
    }

} else {
    echo "Erro: Todos os campos são obrigatórios!";
}
?>