<?php
/**
 * Arquivo: auth.php
 * 
 * Responsável pela proteção de páginas restritas.
 * Verifica se o usuário está logado (sessão ativa).
 * Se não estiver logado, redireciona para a tela de login.
 */

session_start();

// Verifica se a variável de sessão 'user_id' está definida
if (!isset($_SESSION['user_id'])) {
    // Redireciona para login e encerra o script atual
    header("Location: login.php");
    exit;
}
