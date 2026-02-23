<?php
/**
 * Arquivo: login.php
 * 
 * Responsável pelo formulário de Login e autenticação dos usuários.
 * Se o login for bem-sucedido, cria uma sessão e redireciona para o painel principal (index.php).
 */

session_start();
include 'conexao.php';

$erro = "";

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);

    // Validação básica dos campos
    if (empty($usuario) || empty($senha)) {
        $erro = "Preencha todos os campos.";
    } else {
        // Prepara a consulta para buscar o usuário
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Verifica a senha e inicia a sessão
        if ($user && password_verify($senha, $user['senha'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['usuario']; // Armazena nome para exibição
            header("Location: index.php");
            exit;
        } else {
            $erro = "Usuário ou senha incorretos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Gestão de Entrada e Saída</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="CSS/Global.css" rel="stylesheet">
</head>
<body class="login-page">

<div class="login-card">
    <h2>🔐 Login</h2>
    
    <!-- Exibição de mensagens de erro -->
    <?php if($erro): ?>
        <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="usuario" class="form-label">Usuário</label>
            <input type="text" id="usuario" name="usuario" class="form-control" required placeholder="Digite seu usuário">
        </div>
        <div class="mb-3">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" id="senha" name="senha" class="form-control" required placeholder="Digite sua senha">
        </div>
        <button type="submit" class="btn btn-login">Entrar</button>
    </form>
    <div class="login-footer">
        Sistema de Gestão de Entrada e Saída
    </div>
</div>

</body>
</html>
