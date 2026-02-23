<?php
/**
 * Arquivo: fix_password.php
 * 
 * Script utilitário para redefinir manualmente a senha do usuário 'admin'.
 * UTEIS APENAS PARA DEBUG OU RECUPERAÇÃO DE ACESSO.
 * 
 * Define a senha como 'admin' (usando hash seguro).
 */

include 'conexao.php';

$senha = 'admin';
$hash = password_hash($senha, PASSWORD_DEFAULT);

// Atualiza a senha no banco de dados
$stmt = $conn->prepare("UPDATE usuarios SET senha = ? WHERE usuario = 'admin'");
$stmt->bind_param("s", $hash);

if ($stmt->execute()) {
    echo "Password updated successfully to hash.\n";
} else {
    echo "Error updating password: " . $conn->error . "\n";
}
?>
