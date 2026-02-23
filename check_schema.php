<?php
/**
 * Arquivo: check_schema.php
 * 
 * Script de Debug.
 * Exibe a estrutura (descrição) da tabela 'registros'.
 */

include 'conexao.php';
$result = $conn->query("DESCRIBE registros");
while ($row = $result->fetch_assoc()) {
    print_r($row);
}
?>
