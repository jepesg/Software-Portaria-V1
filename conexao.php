<?php
/**
 * Arquivo: conexao.php
 * 
 * Responsável por estabelecer a conexão com o banco de dados MySQL.
 * Configurações:
 * - Host: localhost
 * - Usuário: root
 * - Senha: [definida no código]
 * - Banco: portaria
 */

// Criação da conexão com o banco de dados
$conn = new mysqli("localhost", "root", "124578", "portaria");

// Verifica se houve erro na conexão e interrompe a execução se necessário
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
