<?php
/**
 * Arquivo: add_column.php
 * 
 * Script de Migração (Database Migration).
 * 
 * Funcionalidade:
 * - Verifica se a coluna 'foto' existe na tabela 'registros'.
 * - Se não existir, adiciona a coluna via ALTER TABLE.
 * 
 * Uso: Executar uma única vez para atualizar a estrutura do banco.
 */

include 'conexao.php';

// Verifica se a coluna já existe
$result = $conn->query("SHOW COLUMNS FROM registros LIKE 'foto'");
if ($result->num_rows == 0) {
    // Adiciona a coluna se não existir
    $sql = "ALTER TABLE registros ADD COLUMN foto VARCHAR(255) DEFAULT NULL";
    if ($conn->query($sql) === TRUE) {
        echo "Column 'foto' added successfully";
    } else {
        echo "Error adding column: " . $conn->error;
    }
} else {
    echo "Column 'foto' already exists";
}
?>
