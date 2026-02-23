<?php
/**
 * Arquivo: logout.php
 * 
 * Responsável por encerrar a sessão do usuário e redirecionar para o login.
 */

session_start();

// Destrói todas as sessões ativas
session_unset();
session_destroy();

// Redireciona para o login
header("Location: login.php");
exit;
