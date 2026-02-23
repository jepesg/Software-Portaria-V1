<?php
/**
 * Arquivo: debug_users_2.php
 * 
 * Script de Debug Simplificado.
 * Exibe usuário e dump da senha.
 */

include 'conexao.php';

$result = $conn->query("SELECT usuario, senha FROM usuarios");
while ($row = $result->fetch_assoc()) {
    echo "User: " . $row['usuario'] . "\n";
    echo "Pass dump: ";
    var_dump($row['senha']);
    echo "\n";
}
?>
