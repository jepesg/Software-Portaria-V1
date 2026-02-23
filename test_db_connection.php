<?php
/**
 * Arquivo: test_db_connection.php
 * 
 * Teste Simples de Conexão.
 * Tenta conectar ao banco e exibe mensagem de sucesso ou erro.
 */

$conn = new mysqli("localhost", "root", "124578", "portaria");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>
