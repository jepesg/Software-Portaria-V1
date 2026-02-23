<?php
/**
 * Arquivo: saida.php
 * 
 * Responsável por registrar a saída de um visitante/registro.
 * 
 * Funcionalidades:
 * - Recebe o ID via GET.
 * - Atualiza o campo 'saida' com a data e hora atual no banco de dados.
 * - Redireciona de volta para o Dashboard com mensagem de sucesso.
 */

include 'auth.php';
include 'conexao.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Atualiza a saída com data/hora atual
    $saida = date('Y-m-d H:i:s');
    $sql = "UPDATE registros SET saida = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $saida, $id);

    if ($stmt->execute()) {
        header("Location: index.php?msg=saida_ok");
        exit;
    } else {
        echo "Erro ao registrar saída.";
    }
} else {
    echo "ID inválido.";
}
?>
