<?php
/**
 * Arquivo: check_users.php
 * 
 * Script de Debug.
 * Lista todos os usuários cadastrados e suas informações (dump bruto).
 */

$conn = new mysqli("localhost", "root", "124578", "portaria");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT * FROM usuarios");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        var_dump($row);
    }
} else {
    echo "Error showing users: " . $conn->error;
}
?>
