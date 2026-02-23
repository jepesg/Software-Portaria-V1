<?php
/**
 * Arquivo: debug_users.php
 * 
 * Script de Debug Avançado de Usuários.
 * Exibe usuários, hashes de senha e informações sobre o algoritmo de hash usado.
 */

include 'conexao.php';

$result = $conn->query("SELECT * FROM usuarios");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "User: " . $row['usuario'] . "\n";
        echo "Pass: " . $row['senha'] . "\n";
        echo "Hash info: " . print_r(password_get_info($row['senha']), true) . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}
?>
