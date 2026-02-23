<?php
/**
 * Arquivo: check_fotos.php
 * 
 * Script de Debug.
 * Lista os últimos 5 registros mostrando ID, Nome e o caminho da Foto.
 */

include 'conexao.php';
$result = $conn->query("SELECT id, nome, foto FROM registros ORDER BY id DESC LIMIT 5");
while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Nome: " . $row['nome'] . " | Foto: " . ($row['foto'] ? $row['foto'] : 'NULL') . "\n";
}
?>
