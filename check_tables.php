<?php
/**
 * Arquivo: check_tables.php
 * 
 * Script de Debug.
 * Lista todas as tabelas presentes no banco de dados 'portaria'.
 */

$conn = new mysqli("localhost", "root", "124578", "portaria");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SHOW TABLES");
if ($result) {
    while ($row = $result->fetch_row()) {
        echo $row[0] . "\n";
    }
} else {
    echo "Error showing tables: " . $conn->error;
}
?>
